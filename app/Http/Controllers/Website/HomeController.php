<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $propertiesQuery = Property::query()
            ->where('is_active', true)
            ->orderBy('id');

        $totalPropertiesCount = (clone $propertiesQuery)->count();

        $properties = $propertiesQuery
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
            ->take(3)
            ->get();

        return view('website.home', compact('properties', 'totalPropertiesCount'));
    }
}
