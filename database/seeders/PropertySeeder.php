<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $properties = [
            [
                'name' => 'Griya Kost Alya',
                'slug' => 'griya-kost-alya',
                'address' => 'Mahkota Blok I3 - 1',
            ],
            [
                'name' => 'Griya Kost Elfiffan',
                'slug' => 'griya-kost-elfiffan',
                'address' => 'Mahkota Blok B4 - 3',
            ],
            [
                'name' => 'Griya Kost Rizan',
                'slug' => 'griya-kost-rizan',
                'address' => 'Babakan Tengah',
            ],
            [
                'name' => 'Griya Kost Arimbi',
                'slug' => 'griya-kost-arimbi',
                'address' => 'Mahkota Blok I - 258',
            ],
            [
                'name' => 'Griya Kost Arjuna',
                'slug' => 'griya-kost-arjuna',
                'address' => 'Mahkota Blok I4 - 114',
            ],
            [
                'name' => 'Griya Kost Nakula',
                'slug' => 'griya-kost-nakula',
                'address' => 'Mahkota Blok S - 078',
            ],
        ];

        foreach ($properties as $property) {
            Property::updateOrCreate(
                ['slug' => $property['slug']],
                [
                    'name' => $property['name'],
                    'address' => $property['address'],
                    'description' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}
