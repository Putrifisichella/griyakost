<?php

namespace Tests\Feature;

use App\Models\AccountInvitation;
use App\Models\Bill;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\PropertyImageSeeder;
use Database\Seeders\PropertySeeder;
use Database\Seeders\RoomSeeder;
use Database\Seeders\RoomTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RentalApprovalAndActivationTest extends TestCase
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

    public function test_open_public_register_route_does_not_exist_per_prd(): void
    {
        $this->assertFalse(Route::has('register'));
    }

    public function test_admin_can_approve_application_and_tenant_activates_via_private_link(): void
    {
        $admin = User::create([
            'name' => 'Admin GriyaKost',
            'whatsapp_number' => '081908716960',
            'password' => 'admin12345',
            'role' => 'admin',
        ]);

        $property = Property::where('slug', 'griya-kost-alya')->with('roomTypes.rooms')->firstOrFail();
        $roomType = $property->roomTypes->first();
        $room = $roomType->rooms->first();

        $application = RentalApplication::create([
            'full_name' => 'Siti Aminah',
            'whatsapp_number' => '081399998888',
            'property_id' => $property->id,
            'room_type_id' => $roomType->id,
            'planned_start_date' => '2026-12-05',
            'status' => 'pending',
        ]);

        $loginResponse = $this->post(route('login.store'), [
            'whatsapp_number' => '081908716960',
            'password' => 'admin12345',
        ]);
        $loginResponse->assertRedirect(route('admin.dashboard'));

        $approveResponse = $this->actingAs($admin)->post(route('admin.applications.approve', $application), [
            'room_id' => $room->id,
            'start_date' => '2026-12-05',
            'monthly_rent' => $roomType->monthly_price,
            'admin_notes' => 'Disetujui masuk tanggal 5.',
        ]);

        $approveResponse->assertRedirect(route('admin.applications.show', $application));
        $activationUrl = session('activation_url');
        $this->assertNotEmpty($activationUrl);

        $application->refresh();
        $this->assertSame('approved', $application->status);

        $this->assertDatabaseHas('rentals', [
            'room_id' => $room->id,
            'monthly_rent' => $roomType->monthly_price,
            'status' => 'active',
        ]);

        $bill = Bill::query()->firstOrFail();
        $this->assertSame('2026-12-05', $bill->due_date->toDateString());
        $this->assertSame((int) $roomType->monthly_price, $bill->amount);
        $this->assertSame('unpaid', $bill->status);

        // Room availability on public page should drop from 4 to 3
        $this->assertSame(3, $roomType->fresh()->availableRoomsCount());

        // Logout admin, then activate as tenant via private link
        $this->post(route('logout'));

        $token = basename(parse_url($activationUrl, PHP_URL_PATH));
        $this->get(route('auth.activate.show', $token))->assertStatus(200)->assertSee('Siti Aminah');

        $activateResponse = $this->post(route('auth.activate.store', $token), [
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'email' => 'siti@example.com',
            'address' => 'Bogor',
        ]);

        $activateResponse->assertRedirect(route('tenant.dashboard'));
        $this->assertAuthenticated();
        $this->assertSame('tenant', auth()->user()->role);

        $invitation = AccountInvitation::where('application_id', $application->id)->firstOrFail();
        $this->assertNotNull($invitation->used_at);

        // Reusing the same link should be rejected
        $this->post(route('logout'));
        $this->get(route('auth.activate.show', $token))->assertSee('Tautan Aktivasi Tidak Berlaku');
    }

    public function test_role_based_access_control_prevents_unauthorized_dashboard_access(): void
    {
        $tenant = User::create([
            'name' => 'Penghuni Satu',
            'whatsapp_number' => '081111111111',
            'password' => 'password123',
            'role' => 'tenant',
        ]);

        $admin = User::create([
            'name' => 'Admin GriyaKost',
            'whatsapp_number' => '081908716960',
            'password' => 'admin12345',
            'role' => 'admin',
        ]);

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('tenant.dashboard'))->assertRedirect(route('login'));

        $this->actingAs($tenant)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($admin)->get(route('tenant.dashboard'))->assertStatus(403);
    }
}
