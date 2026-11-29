<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Rental;
use App\Models\RentalApplication;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProperties = Property::query()->where('is_active', true)->count();
        $totalActiveRooms = Room::query()->where('is_active', true)->count();
        $availableRooms = Room::query()->available()->count();
        $occupiedRooms = max(0, $totalActiveRooms - $availableRooms);

        $pendingApplicationsCount = RentalApplication::query()->where('status', 'pending')->count();
        $activeTenantsCount = Tenant::query()->whereHas('rentals', fn ($q) => $q->where('status', 'active'))->count();
        $activeRentalsCount = Rental::query()->where('status', 'active')->count();
        $unpaidBillsCount = Bill::query()->where('status', 'unpaid')->count();
        $unpaidBillsTotal = (int) Bill::query()->where('status', 'unpaid')->sum('amount');
        $monthlyRevenue = (int) Payment::query()
            ->where('status', 'success')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        $recentApplications = RentalApplication::query()
            ->with(['property', 'roomType'])
            ->latest()
            ->take(5)
            ->get();

        $upcomingBills = Bill::query()
            ->where('status', 'unpaid')
            ->with(['rental.tenant', 'rental.room.roomType.property'])
            ->orderBy('due_date')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProperties',
            'totalActiveRooms',
            'availableRooms',
            'occupiedRooms',
            'pendingApplicationsCount',
            'activeTenantsCount',
            'activeRentalsCount',
            'unpaidBillsCount',
            'unpaidBillsTotal',
            'monthlyRevenue',
            'recentApplications',
            'upcomingBills',
        ));
    }
}
