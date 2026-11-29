<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Rental;
use Carbon\Carbon;

class BillGeneratorService
{
    public function ensureFirstBill(Rental $rental): Bill
    {
        $existing = $rental->bills()->orderBy('period_start')->first();

        if ($existing) {
            return $existing;
        }

        return $this->createBillForOffset($rental, 0);
    }

    public function generateNextBill(Rental $rental): Bill
    {
        $existingCount = $rental->bills()->count();

        if ($existingCount === 0) {
            return $this->createBillForOffset($rental, 0);
        }

        $nextOffset = $existingCount;

        while (true) {
            $periodStart = $rental->start_date->copy()->addMonthsNoOverflow($nextOffset)->toDateString();

            $exists = $rental->bills()->where('period_start', $periodStart)->exists();

            if (! $exists) {
                return $this->createBillForOffset($rental, $nextOffset);
            }

            $nextOffset++;
        }
    }

    public function generateUpcomingBills(?Carbon $upToDate = null): int
    {
        $horizon = ($upToDate ?? now())->copy()->addDays(7)->startOfDay();
        $created = 0;

        $activeRentals = Rental::query()
            ->where('status', 'active')
            ->with('bills')
            ->get();

        foreach ($activeRentals as $rental) {
            $offset = 0;

            while (true) {
                $periodStart = $rental->start_date->copy()->addMonthsNoOverflow($offset)->startOfDay();

                if ($periodStart->greaterThan($horizon)) {
                    break;
                }

                if ($rental->end_date && $periodStart->greaterThan($rental->end_date->copy()->startOfDay())) {
                    break;
                }

                $alreadyExists = $rental->bills->contains(
                    fn (Bill $bill): bool => $bill->period_start->toDateString() === $periodStart->toDateString()
                );

                if (! $alreadyExists) {
                    $bill = $this->createBillForOffset($rental, $offset);
                    $rental->bills->push($bill);
                    $created++;
                }

                $offset++;
            }
        }

        return $created;
    }

    private function createBillForOffset(Rental $rental, int $monthOffset): Bill
    {
        $periodStart = $rental->start_date->copy()->addMonthsNoOverflow($monthOffset);
        $periodEnd = $rental->start_date->copy()->addMonthsNoOverflow($monthOffset + 1)->subDay();

        return Bill::firstOrCreate(
            [
                'rental_id' => $rental->id,
                'period_start' => $periodStart->toDateString(),
            ],
            [
                'period_end' => $periodEnd->toDateString(),
                'due_date' => $periodStart->toDateString(),
                'amount' => $rental->monthly_rent,
                'status' => 'unpaid',
            ]
        );
    }
}
