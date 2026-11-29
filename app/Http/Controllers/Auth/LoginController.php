<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(
                Auth::user()->role === 'admin' ? 'admin.dashboard' : 'tenant.dashboard'
            );
        }

        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string'],
        ]);

        $normalized = PhoneNumber::normalizeLocal($validated['whatsapp_number']);

        $user = User::query()
            ->where('whatsapp_number', $normalized)
            ->orWhere('whatsapp_number', $validated['whatsapp_number'])
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('whatsapp_number', 'remember'))
                ->withErrors([
                    'whatsapp_number' => 'Nomor WhatsApp atau kata sandi tidak sesuai.',
                ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(
            route($user->role === 'admin' ? 'admin.dashboard' : 'tenant.dashboard')
        );
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
