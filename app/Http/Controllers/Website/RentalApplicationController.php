<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RentalApplicationController extends Controller
{
    public function create(): View
    {
        $properties = Property::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->with([
                'roomTypes' => function ($query): void {
                    $query->where('is_active', true);
                },
            ])
            ->get();

        return view('website.rental-applications.create', compact('properties'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'property_id' => [
                'required',
                'integer',
                Rule::exists('properties', 'id')->where('is_active', true),
            ],
            'room_type_id' => [
                'required',
                'integer',
                Rule::exists('room_types', 'id')
                    ->where('is_active', true)
                    ->where('property_id', $request->input('property_id')),
            ],
            'planned_start_date' => ['required', 'date', 'after_or_equal:today'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['whatsapp_number'] = PhoneNumber::normalizeLocal($validated['whatsapp_number']);

        RentalApplication::create($validated);

        return redirect()
            ->route('website.rental-applications.create')
            ->with('success', 'Pengajuan sewa berhasil dikirim. Admin GriyaKost akan meninjau pengajuan dan menghubungi Anda melalui WhatsApp.');
    }
}
