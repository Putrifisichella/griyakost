<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Database\Seeder;

class PropertyImageSeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            'griya-kost-alya' => 'alya.png',
            'griya-kost-elfiffan' => 'elfiffan.png',
            'griya-kost-rizan' => 'rizan.png',
            'griya-kost-arimbi' => 'arimbi.png',
            'griya-kost-arjuna' => 'arjuna.png',
            'griya-kost-nakula' => 'nakula.png',
        ];

        foreach ($images as $propertySlug => $fileName) {
            $property = Property::where('slug', $propertySlug)->firstOrFail();

            PropertyImage::updateOrCreate(
                [
                    'property_id' => $property->id,
                    'image_path' => 'properties/' . $fileName,
                ],
                [
                    'caption' => $property->name,
                    'sort_order' => 1,
                    'is_primary' => true,
                ]
            );
        }
    }
}
