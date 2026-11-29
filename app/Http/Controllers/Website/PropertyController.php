<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(): View
    {
        $properties = Property::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->with([
                'images',
                'roomTypes' => function ($query): void {
                    $query->where('is_active', true)
                        ->with([
                            'rooms' => function ($roomQuery): void {
                                $roomQuery->where('is_active', true)
                                    ->with([
                                        'rentals' => function ($rentalQuery): void {
                                            $rentalQuery->where('status', 'active');
                                        },
                                    ]);
                            },
                        ]);
                },
            ])
            ->get();

        return view('website.properties.index', compact('properties'));
    }

    public function show(string $slug): View
    {
        $property = Property::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->with([
                'images',
                'roomTypes' => function ($query): void {
                    $query->where('is_active', true)
                        ->with([
                            'rooms' => function ($roomQuery): void {
                                $roomQuery->where('is_active', true)
                                    ->with([
                                        'rentals' => function ($rentalQuery): void {
                                            $rentalQuery->where('status', 'active');
                                        },
                                    ]);
                            },
                        ]);
                },
            ])
            ->firstOrFail();

        return view('website.properties.show', compact('property'));
    }
}
