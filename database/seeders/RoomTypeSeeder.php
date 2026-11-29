<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $roomTypes = [
            'griya-kost-alya' => [
                [
                    'name' => 'Tanpa AC',
                    'slug' => 'tanpa-ac',
                    'monthly_price' => 750000,
                    'description' => 'Kamar berukuran 3 x 4 meter tanpa AC.',
                ],
                [
                    'name' => 'Dengan AC',
                    'slug' => 'dengan-ac',
                    'monthly_price' => 1000000,
                    'description' => 'Kamar berukuran 3 x 4 meter dengan AC.',
                ],
            ],
            'griya-kost-elfiffan' => [
                [
                    'name' => 'Tanpa AC',
                    'slug' => 'tanpa-ac',
                    'monthly_price' => 750000,
                    'description' => 'Kamar berukuran 3 x 4 meter tanpa AC.',
                ],
                [
                    'name' => 'Dengan AC',
                    'slug' => 'dengan-ac',
                    'monthly_price' => 1000000,
                    'description' => 'Kamar berukuran 3 x 4 meter dengan AC.',
                ],
            ],
            'griya-kost-rizan' => [
                [
                    'name' => 'Tanpa AC',
                    'slug' => 'tanpa-ac',
                    'monthly_price' => 750000,
                    'description' => 'Kamar berukuran 3 x 4 meter tanpa AC.',
                ],
            ],
            'griya-kost-arimbi' => [
                [
                    'name' => 'Tanpa AC',
                    'slug' => 'tanpa-ac',
                    'monthly_price' => 1000000,
                    'description' => 'Kamar berukuran 4 x 4 meter tanpa AC.',
                ],
                [
                    'name' => 'Dengan AC',
                    'slug' => 'dengan-ac',
                    'monthly_price' => 1500000,
                    'description' => 'Kamar berukuran 4 x 4 meter dengan AC.',
                ],
            ],
            'griya-kost-arjuna' => [
                [
                    'name' => 'Tanpa AC',
                    'slug' => 'tanpa-ac',
                    'monthly_price' => 750000,
                    'description' => 'Kamar berukuran 3 x 4 meter tanpa AC.',
                ],
                [
                    'name' => 'Dengan AC',
                    'slug' => 'dengan-ac',
                    'monthly_price' => 1000000,
                    'description' => 'Kamar berukuran 3 x 4 meter dengan AC.',
                ],
            ],
            'griya-kost-nakula' => [
                [
                    'name' => 'Tanpa AC',
                    'slug' => 'tanpa-ac',
                    'monthly_price' => 750000,
                    'description' => 'Kamar berukuran 3 x 4 meter tanpa AC.',
                ],
                [
                    'name' => 'Dengan AC',
                    'slug' => 'dengan-ac',
                    'monthly_price' => 1000000,
                    'description' => 'Kamar berukuran 3 x 4 meter dengan AC.',
                ],
            ],
        ];

        foreach ($roomTypes as $propertySlug => $types) {
            $property = Property::where('slug', $propertySlug)->firstOrFail();

            $facilities = [
                'Kamar mandi dalam',
                'Parkir dalam',
                'Dapur bersama',
                'Wi-Fi',
            ];

            if ($propertySlug === 'griya-kost-arimbi') {
                $facilities[] = 'Listrik dan air termasuk harga sewa';
            } else {
                $facilities[] = 'Listrik dan air tidak termasuk harga sewa';
            }

            foreach ($types as $type) {
                RoomType::updateOrCreate(
                    [
                        'property_id' => $property->id,
                        'slug' => $type['slug'],
                    ],
                    [
                        'name' => $type['name'],
                        'description' => $type['description'],
                        'monthly_price' => $type['monthly_price'],
                        'facilities' => $facilities,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
