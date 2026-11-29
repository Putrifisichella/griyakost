<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['whatsapp_number' => '081908716960'],
            [
                'name' => 'Admin GriyaKost',
                'email' => 'admin@griyakost.local',
                'password' => 'admin12345',
                'role' => 'admin',
            ]
        );

        $this->call([
            PropertySeeder::class,
            PropertyImageSeeder::class,
            RoomTypeSeeder::class,
            RoomSeeder::class,
        ]);
    }
}
