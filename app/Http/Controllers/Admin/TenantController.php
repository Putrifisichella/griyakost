<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Room;
use App\Models\Tenant;
use App\Services\BillGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(): View
    {
        $tenants = Tenant::query()
            ->with([
                'user',
                'rentals.room.roomType.property',
                'rentals.bills',
            ])
            ->latest()
            ->get();

        return view('admin.tenants.index', compact('tenants'));
    }

    public function show(Tenant $tenant): View
    {
        $tenant->load([
            'user',
            'rentalApplication.accountInvitation',
            'rentals.room.roomType.property',
            'rentals.bills.payments',
        ]);

        $availableRooms = Room::query()
            ->available()
            ->with('roomType.property')
            ->orderBy('room_number')
            ->get();

        return view('admin.tenants.show', compact('tenant', 'availableRooms'));
    }

    public function storeRental(
        Request $request,
        Tenant $tenant,
        BillGeneratorService $billGenerator
    ): RedirectResponse {
        $validated = $request->validate([
            'room_id' => [
                'required',
                'integer',
                Rule::exists('rooms', 'id')->where('is_active', true),
            ],
            'start_date' => ['required', 'date'],
            'monthly_rent' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $room = Room::query()->findOrFail($validated['room_id']);

        if (! $room->isAvailable()) {
            return back()->with('error', 'Kamar yang dipilih sedang terisi atau tidak aktif.');
        }

        DB::transaction(function () use ($tenant, $validated, $billGenerator): void {
            $rental = Rental::create([
                'tenant_id' => $tenant->id,
                'room_id' => $validated['room_id'],
                'monthly_rent' => $validated['monthly_rent'],
                'start_date' => $validated['start_date'],
                'status' => 'active',
                'notes' => $validated['notes'] ?? null,
            ]);

            $billGenerator->ensureFirstBill($rental);
        });

        return redirect()
            ->route('admin.tenants.show', $tenant)
            ->with('success', 'Kontrak sewa baru dan tagihan awal berhasil dibuat.');
    }

    public function updateRentalStatus(Request $request, Rental $rental): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'completed', 'cancelled'])],
            'end_date' => ['nullable', 'date'],
        ]);

        $rental->update([
            'status' => $validated['status'],
            'end_date' => $validated['end_date'] ?? ($validated['status'] !== 'active' ? now()->toDateString() : null),
        ]);

        return redirect()
            ->route('admin.tenants.show', $rental->tenant_id)
            ->with('success', 'Status masa sewa berhasil diperbarui.');
    }
}
