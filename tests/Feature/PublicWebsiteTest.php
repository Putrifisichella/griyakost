<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\RentalApplication;
use Database\Seeders\PropertyImageSeeder;
use Database\Seeders\PropertySeeder;
use Database\Seeders\RoomSeeder;
use Database\Seeders\RoomTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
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

    public function test_home_page_displays_redesigned_sections_and_featured_properties(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Temukan Kost Idamanmu di GriyaKost!');
        $response->assertSee('Cari Kost Sekarang');
        $response->assertSee('Daftar Kost Pilihan');
        $response->assertSee('Keunggulan GriyaKost');
        $response->assertSee('Terpercaya');
        $response->assertSee('Pembayaran Mudah');
        $response->assertSee('Fasilitas Lengkap');
        $response->assertSee('Masuk');
        $response->assertSee('Daftar');
        $response->assertSee('2026 GriyaKost. All rights reserved.');
        $response->assertSee('Lihat Semua (6 Kost)');
    }

    public function test_property_catalog_displays_all_six_properties(): void
    {
        $response = $this->get(route('website.properties.index'));

        $response->assertStatus(200);

        foreach (Property::all() as $property) {
            $response->assertSee($property->name);
            $response->assertSee($property->address);
        }
    }

    public function test_property_detail_displays_room_types_availability_and_whatsapp(): void
    {
        $property = Property::where('slug', 'griya-kost-alya')->firstOrFail();

        $response = $this->get(route('website.properties.show', $property->slug));

        $response->assertStatus(200);
        $response->assertSee($property->name);
        $response->assertSee('Tanpa AC');
        $response->assertSee('Dengan AC');
        $response->assertSee('Tersedia 4 kamar');
        $response->assertSee('6281908716960');
    }

    public function test_visitor_can_submit_rental_application(): void
    {
        $property = Property::where('slug', 'griya-kost-alya')->with('roomTypes')->firstOrFail();
        $roomType = $property->roomTypes->first();

        $response = $this->post(route('website.rental-applications.store'), [
            'full_name' => 'Budi Santoso',
            'whatsapp_number' => '+62 812-3456-7890',
            'property_id' => $property->id,
            'room_type_id' => $roomType->id,
            'planned_start_date' => now()->addDays(3)->toDateString(),
            'message' => 'Ingin survei kamar besok.',
        ]);

        $response->assertRedirect(route('website.rental-applications.create'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('rental_applications', [
            'full_name' => 'Budi Santoso',
            'whatsapp_number' => '081234567890',
            'property_id' => $property->id,
            'room_type_id' => $roomType->id,
            'status' => 'pending',
        ]);

        $application = RentalApplication::firstOrFail();
        $this->assertSame('pending', $application->status);
    }
}
