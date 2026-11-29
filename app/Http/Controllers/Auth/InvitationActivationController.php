<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AccountInvitation;
use App\Models\Tenant;
use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationActivationController extends Controller
{
    public function show(string $token): View
    {
        $invitation = $this->findInvitation($token);

        if (! $this->isUsable($invitation)) {
            return view('auth.activate-invalid', [
                'reason' => $this->invalidReason($invitation),
            ]);
        }

        $invitation->load([
            'rentalApplication.property',
            'rentalApplication.roomType',
            'rentalApplication.tenant.rentals.room.roomType',
        ]);

        return view('auth.activate', [
            'token' => $token,
            'invitation' => $invitation,
            'application' => $invitation->rentalApplication,
        ]);
    }

    public function store(Request $request, string $token): RedirectResponse
    {
        $invitation = $this->findInvitation($token);

        if (! $this->isUsable($invitation)) {
            return redirect()
                ->route('auth.activate.show', $token)
                ->with('error', $this->invalidReason($invitation));
        }

        $invitation->load('rentalApplication.tenant.user');
        $existingUserId = $invitation->rentalApplication?->tenant?->user_id;

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($existingUserId),
            ],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
        ]);

        $user = DB::transaction(function () use ($invitation, $validated): User {
            $lockedInvitation = AccountInvitation::query()
                ->whereKey($invitation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $this->isUsable($lockedInvitation)) {
                abort(410, 'Tautan aktivasi sudah tidak berlaku.');
            }

            $application = $lockedInvitation->rentalApplication()->with('tenant.user')->firstOrFail();
            $normalizedWhatsapp = PhoneNumber::normalizeLocal($application->whatsapp_number);

            $tenant = $application->tenant;
            $user = $tenant?->user;

            if (! $user) {
                $user = User::create([
                    'name' => $application->full_name,
                    'email' => $validated['email'] ?? null,
                    'whatsapp_number' => $normalizedWhatsapp,
                    'password' => $validated['password'],
                    'role' => 'tenant',
                ]);
            } else {
                $user->update([
                    'name' => $application->full_name,
                    'email' => $validated['email'] ?? $user->email,
                    'whatsapp_number' => $normalizedWhatsapp,
                    'password' => $validated['password'],
                    'role' => 'tenant',
                ]);
            }

            if (! $tenant) {
                Tenant::create([
                    'user_id' => $user->id,
                    'application_id' => $application->id,
                    'full_name' => $application->full_name,
                    'whatsapp_number' => $normalizedWhatsapp,
                    'address' => $validated['address'] ?? null,
                    'date_of_birth' => $validated['date_of_birth'] ?? null,
                ]);
            } else {
                $tenant->update([
                    'address' => $validated['address'] ?? $tenant->address,
                    'date_of_birth' => $validated['date_of_birth'] ?? $tenant->date_of_birth,
                ]);
            }

            $lockedInvitation->update([
                'used_at' => now(),
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('tenant.dashboard')
            ->with('success', 'Akun penghuni Anda berhasil diaktifkan. Selamat datang di GriyaKost!');
    }

    private function findInvitation(string $token): ?AccountInvitation
    {
        return AccountInvitation::query()
            ->where('token_hash', hash('sha256', $token))
            ->with('rentalApplication')
            ->first();
    }

    private function isUsable(?AccountInvitation $invitation): bool
    {
        if (! $invitation) {
            return false;
        }

        if ($invitation->used_at !== null) {
            return false;
        }

        if ($invitation->expires_at === null || $invitation->expires_at->isPast()) {
            return false;
        }

        return $invitation->rentalApplication?->status === 'approved';
    }

    private function invalidReason(?AccountInvitation $invitation): string
    {
        if (! $invitation) {
            return 'Tautan aktivasi tidak ditemukan atau tidak valid.';
        }

        if ($invitation->used_at !== null) {
            return 'Tautan aktivasi ini sudah pernah digunakan. Silakan masuk menggunakan nomor WhatsApp dan kata sandi Anda.';
        }

        if ($invitation->expires_at === null || $invitation->expires_at->isPast()) {
            return 'Tautan aktivasi sudah kedaluwarsa. Silakan hubungi admin GriyaKost melalui WhatsApp untuk meminta tautan baru.';
        }

        return 'Pengajuan sewa belum disetujui atau tidak memenuhi syarat aktivasi.';
    }
}
