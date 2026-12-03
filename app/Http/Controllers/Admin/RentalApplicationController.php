<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountInvitation;
use App\Models\Rental;
use App\Models\RentalApplication;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use App\Services\BillGeneratorService;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RentalApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $applications = RentalApplication::query()
            ->with(['property', 'roomType', 'accountInvitation', 'tenant'])
            ->when(
                in_array($status, ['pending', 'approved', 'rejected'], true),
                fn ($q) => $q->where('status', $status)
            )
            ->latest()
            ->get();

        $counts = [
            'all' => RentalApplication::query()->count(),
            'pending' => RentalApplication::query()->where('status', 'pending')->count(),
            'approved' => RentalApplication::query()->where('status', 'approved')->count(),
            'rejected' => RentalApplication::query()->where('status', 'rejected')->count(),
        ];

        return view('admin.applications.index', compact('applications', 'status', 'counts'));
    }

    public function show(RentalApplication $application): View
    {
        $application->load([
            'property',
            'roomType',
            'reviewer',
            'accountInvitation',
            'tenant.rentals.room.roomType.property',
        ]);

        $availableRooms = Room::query()
            ->available()
            ->whereHas('roomType', fn ($q) => $q->where('property_id', $application->property_id))
            ->with('roomType')
            ->orderBy('room_number')
            ->get();

        return view('admin.applications.show', compact('application', 'availableRooms'));
    }

    public function approve(
        Request $request,
        RentalApplication $application,
        BillGeneratorService $billGenerator
    ): RedirectResponse {
        if ($application->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'room_id' => [
                'required',
                'integer',
                Rule::exists('rooms', 'id')->where('is_active', true),
            ],
            'start_date' => ['required', 'date'],
            'monthly_rent' => ['required', 'integer', 'min:0'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $room = Room::query()->with('roomType')->findOrFail($validated['room_id']);

        if ($room->roomType?->property_id !== $application->property_id) {
            return back()
                ->withInput()
                ->with('error', 'Kamar yang dipilih tidak sesuai dengan properti pada pengajuan ini.');
        }

        if (! $room->isAvailable()) {
            return back()
                ->withInput()
                ->with('error', 'Kamar yang dipilih sedang terisi atau tidak aktif. Pilih kamar lain yang tersedia.');
        }

        $plainToken = Str::random(64);
        $normalizedWhatsapp = PhoneNumber::normalizeLocal($application->whatsapp_number);

        DB::transaction(function () use ($application, $validated, $room, $plainToken, $normalizedWhatsapp, $billGenerator): void {
            $application->update([
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'admin_notes' => $validated['admin_notes'] ?? null,
            ]);

            $user = User::query()
                ->where('whatsapp_number', $normalizedWhatsapp)
                ->first();

            if (! $user) {
                $user = User::create([
                    'name' => $application->full_name,
                    'whatsapp_number' => $normalizedWhatsapp,
                    'password' => Str::random(40),
                    'role' => 'tenant',
                ]);
            }

            $tenant = Tenant::query()->where('user_id', $user->id)->first();

            if (! $tenant) {
                $tenant = Tenant::create([
                    'user_id' => $user->id,
                    'application_id' => $application->id,
                    'full_name' => $application->full_name,
                    'whatsapp_number' => $normalizedWhatsapp,
                ]);
            }

            $rental = Rental::create([
                'tenant_id' => $tenant->id,
                'room_id' => $room->id,
                'monthly_rent' => $validated['monthly_rent'],
                'start_date' => $validated['start_date'],
                'status' => 'active',
                'notes' => $validated['admin_notes'] ?? null,
            ]);

            $billGenerator->ensureFirstBill($rental);

            AccountInvitation::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'created_by' => Auth::id(),
                    'token_hash' => hash('sha256', $plainToken),
                    'expires_at' => now()->addDays(7),
                    'used_at' => null,
                ]
            );
        });

        $activationUrl = route('auth.activate.show', $plainToken);
        $whatsappMessage = "Halo {$application->full_name}, pengajuan sewa Anda di {$application->property->name} telah disetujui! Silakan aktifkan akun penghuni GriyaKost Anda melalui tautan privat berikut: {$activationUrl}";

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('success', 'Pengajuan sewa disetujui, kamar telah ditetapkan, dan tautan privat aktivasi akun siap dibagikan.')
            ->with('activation_url', $activationUrl)
            ->with('activation_whatsapp_url', PhoneNumber::toWhatsAppUrl($application->whatsapp_number, $whatsappMessage));
    }

    public function reject(Request $request, RentalApplication $application): RedirectResponse
    {
        if ($application->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $application->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('success', 'Pengajuan sewa telah ditolak.');
    }

    public function regenerateInvitation(RentalApplication $application): RedirectResponse
    {
        if ($application->status !== 'approved') {
            return back()->with('error', 'Tautan aktivasi hanya tersedia untuk pengajuan yang disetujui.');
        }

        if ($application->accountInvitation?->used_at !== null) {
            return back()->with('error', 'Akun penghuni untuk pengajuan ini sudah diaktifkan.');
        }

        $plainToken = Str::random(64);

        AccountInvitation::updateOrCreate(
            ['application_id' => $application->id],
            [
                'created_by' => Auth::id(),
                'token_hash' => hash('sha256', $plainToken),
                'expires_at' => now()->addDays(7),
                'used_at' => null,
            ]
        );

        $activationUrl = route('auth.activate.show', $plainToken);
        $whatsappMessage = "Halo {$application->full_name}, berikut tautan privat baru untuk aktivasi akun penghuni GriyaKost Anda: {$activationUrl}";

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('success', 'Tautan privat aktivasi akun baru berhasil dibuat.')
            ->with('activation_url', $activationUrl)
            ->with('activation_whatsapp_url', PhoneNumber::toWhatsAppUrl($application->whatsapp_number, $whatsappMessage));
    }
}
