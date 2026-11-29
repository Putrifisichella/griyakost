<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $roomTypes = RoomType::query()->get();

        foreach ($roomTypes as $roomType) {
            $prefix = $roomType->slug === 'dengan-ac' ? 'AC' : 'STD';

            for ($number = 1; $number <= 4; $number++) {
                Room::updateOrCreate(
                    [
                        'room_type_id' => $roomType->id,
                        'room_number' => sprintf('%s-%02d', $prefix, $number),
                    ],
                    [
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
