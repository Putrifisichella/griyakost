<?php

namespace Tests\Feature;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Rental;
use App\Models\RentalApplication;
use App\Models\Tenant;
use App\Models\User;
use App\Services\BillGeneratorService;
use Database\Seeders\PropertyImageSeeder;
use Database\Seeders\PropertySeeder;
use Database\Seeders\RoomSeeder;
use Database\Seeders\RoomTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantBillingAndPaymentTest extends TestCase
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

    public function test_tenant_can_view_and_pay_own_bill_and_cannot_pay_other_tenant_bill(): void
    {
        $property = Property::where('slug', 'griya-kost-alya')->with('roomTypes.rooms')->firstOrFail();
        $roomType = $property->roomTypes->first();
        $room1 = $roomType->rooms[0];
        $room2 = $roomType->rooms[1];

        [$user1, $bill1] = $this->createTenantWithBill('Penghuni 1', '081200000001', $property->id, $roomType->id, $room1->id, '2026-11-05');
        [$user2, $bill2] = $this->createTenantWithBill('Penghuni 2', '081200000002', $property->id, $roomType->id, $room2->id, '2026-11-22');

        // Due dates follow each tenant's individual start_date
        $this->assertSame('2026-11-05', $bill1->due_date->toDateString());
        $this->assertSame('2026-11-22', $bill2->due_date->toDateString());

        // Tenant 1 cannot view or pay Tenant 2's bill
        $this->actingAs($user1)->get(route('tenant.bills.show', $bill2))->assertStatus(403);
        $this->actingAs($user1)->post(route('tenant.bills.pay', $bill2))->assertStatus(403);

        // Tenant 1 initiates and completes payment
        $payResponse = $this->actingAs($user1)->post(route('tenant.bills.pay', $bill1));
        $payment = Payment::where('bill_id', $bill1->id)->firstOrFail();
        $payResponse->assertRedirect(route('tenant.payments.checkout', $payment));

        $completeResponse = $this->actingAs($user1)->post(route('tenant.payments.complete', $payment), [
            'payment_type' => 'qris',
            'outcome' => 'settlement',
        ]);

        $completeResponse->assertRedirect(route('tenant.bills.show', $bill1));

        $this->assertSame('success', $payment->fresh()->status);
        $this->assertSame('paid', $bill1->fresh()->status);
        $this->assertDatabaseHas('payment_notifications', [
            'payment_id' => $payment->id,
            'signature_verified' => true,
        ]);
    }

    public function test_bill_generator_follows_individual_tenant_start_date_each_month(): void
    {
        $property = Property::where('slug', 'griya-kost-arimbi')->with('roomTypes.rooms')->firstOrFail();
        $roomType = $property->roomTypes->first();
        $room = $roomType->rooms->first();

        [, $firstBill] = $this->createTenantWithBill('Penghuni Arimbi', '081200000003', $property->id, $roomType->id, $room->id, '2026-10-18');
        $rental = $firstBill->rental;

        $service = app(BillGeneratorService::class);
        $secondBill = $service->generateNextBill($rental);

        $this->assertSame('2026-11-18', $secondBill->period_start->toDateString());
        $this->assertSame('2026-11-18', $secondBill->due_date->toDateString());
        $this->assertSame('2026-12-17', $secondBill->period_end->toDateString());
    }

    /**
     * @return array{0: User, 1: Bill}
     */
    private function createTenantWithBill(
        string $name,
        string $whatsapp,
        int $propertyId,
        int $roomTypeId,
        int $roomId,
        string $startDate
    ): array {
        $application = RentalApplication::create([
            'full_name' => $name,
            'whatsapp_number' => $whatsapp,
            'property_id' => $propertyId,
            'room_type_id' => $roomTypeId,
            'planned_start_date' => $startDate,
            'status' => 'approved',
        ]);

        $user = User::create([
            'name' => $name,
            'whatsapp_number' => $whatsapp,
            'password' => 'password123',
            'role' => 'tenant',
        ]);

        $tenant = Tenant::create([
            'user_id' => $user->id,
            'application_id' => $application->id,
            'full_name' => $name,
            'whatsapp_number' => $whatsapp,
        ]);

        $rental = Rental::create([
            'tenant_id' => $tenant->id,
            'room_id' => $roomId,
            'monthly_rent' => 750000,
            'start_date' => $startDate,
            'status' => 'active',
        ]);

        $bill = app(BillGeneratorService::class)->ensureFirstBill($rental);

        return [$user, $bill];
    }
}
