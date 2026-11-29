<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\PropertyImageSeeder;
use Database\Seeders\PropertySeeder;
use Database\Seeders\RoomSeeder;
use Database\Seeders\RoomTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            PropertySeeder::class,
            PropertyImageSeeder::class,
            RoomTypeSeeder::class,
            RoomSeeder::class,
        ]);
    }

    public function test_admin_can_manage_properties_rooms_applications_and_billing(): void
    {
        $admin = User::create([
            'name' => 'Admin GriyaKost',
            'whatsapp_number' => '081908716960',
            'password' => 'admin12345',
            'role' => 'admin',
        ]);

        $property = Property::where('slug', 'griya-kost-nakula')->with('roomTypes')->firstOrFail();
        $roomType = $property->roomTypes->first();

        // Admin updates property description
        $this->actingAs($admin)
            ->put(route('admin.properties.update', $property), [
                'name' => $property->name,
                'address' => $property->address,
                'description' => 'Lokasi tenang dan strategis dekat kampus.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.properties.edit', $property));

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'description' => 'Lokasi tenang dan strategis dekat kampus.',
        ]);

        // Admin adds a new room
        $this->actingAs($admin)
            ->post(route('admin.rooms.store', $roomType), [
                'room_number' => 'NEW-09',
            ])
            ->assertRedirect(route('admin.properties.edit', $property));

        $this->assertDatabaseHas('rooms', [
            'room_type_id' => $roomType->id,
            'room_number' => 'NEW-09',
        ]);

        // Admin rejects an application
        $application = RentalApplication::create([
            'full_name' => 'Calon Ditolak',
            'whatsapp_number' => '081277776666',
            'property_id' => $property->id,
            'room_type_id' => $roomType->id,
            'planned_start_date' => '2026-12-10',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.applications.reject', $application), [
                'admin_notes' => 'Kamar penuh pada tanggal tersebut.',
            ])
            ->assertRedirect(route('admin.applications.show', $application));

        $this->assertDatabaseHas('rental_applications', [
            'id' => $application->id,
            'status' => 'rejected',
        ]);

        // Admin pages load cleanly
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.properties.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.applications.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.tenants.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.bills.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.payments.index'))->assertStatus(200);
    }
}
