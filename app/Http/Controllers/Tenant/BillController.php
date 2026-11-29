<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillController extends Controller
{
    public function index(Request $request): View
    {
        $tenant = $request->user()->tenant;

        $bills = $tenant
            ? Bill::query()
                ->whereHas('rental', fn ($q) => $q->where('tenant_id', $tenant->id))
                ->with(['rental.room.roomType.property', 'payments'])
                ->orderByDesc('period_start')
                ->get()
            : collect();

        return view('tenant.bills.index', compact('tenant', 'bills'));
    }

    public function show(Request $request, Bill $bill): View
    {
        $tenant = $request->user()->tenant;

        abort_unless(
            $tenant && $bill->rental && $bill->rental->tenant_id === $tenant->id,
            403
        );

        $bill->load(['rental.room.roomType.property', 'payments']);

        return view('tenant.bills.show', compact('bill'));
    }
}
