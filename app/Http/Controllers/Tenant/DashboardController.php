<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $tenant = $user->tenant()->with([
            'rentals.room.roomType.property',
            'rentals.bills.payments',
        ])->first();

        $activeRental = $tenant?->rentals?->firstWhere('status', 'active')
            ?? $tenant?->rentals?->sortByDesc('start_date')->first();

        $bills = $tenant
            ? Bill::query()
                ->whereHas('rental', fn ($q) => $q->where('tenant_id', $tenant->id))
                ->with(['rental.room.roomType.property', 'payments'])
                ->orderByRaw("CASE WHEN status = 'unpaid' THEN 0 ELSE 1 END")
                ->orderBy('due_date')
                ->get()
            : collect();

        $unpaidBills = $bills->where('status', 'unpaid');
        $recentPayments = $tenant
            ? Payment::query()
                ->whereHas('bill.rental', fn ($q) => $q->where('tenant_id', $tenant->id))
                ->with('bill')
                ->latest()
                ->take(5)
                ->get()
            : collect();

        return view('tenant.dashboard', compact(
            'user',
            'tenant',
            'activeRental',
            'bills',
            'unpaidBills',
            'recentPayments',
        ));
    }
}
