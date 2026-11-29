<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Rental;
use App\Services\BillGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function bills(Request $request): View
    {
        $status = $request->string('status')->toString();
        $propertyId = $request->integer('property_id');

        $bills = Bill::query()
            ->with(['rental.tenant', 'rental.room.roomType.property', 'payments'])
            ->when(
                in_array($status, ['unpaid', 'paid', 'cancelled'], true),
                fn ($q) => $q->where('status', $status)
            )
            ->when(
                $propertyId > 0,
                fn ($q) => $q->whereHas('rental.room.roomType', fn ($rq) => $rq->where('property_id', $propertyId))
            )
            ->orderByRaw("CASE WHEN status = 'unpaid' THEN 0 ELSE 1 END")
            ->orderBy('due_date')
            ->get();

        $properties = Property::query()->orderBy('id')->get();

        return view('admin.billing.bills', compact('bills', 'properties', 'status', 'propertyId'));
    }

    public function generateUpcoming(BillGeneratorService $billGenerator): RedirectResponse
    {
        $count = $billGenerator->generateUpcomingBills();

        return redirect()
            ->route('admin.bills.index')
            ->with('success', $count > 0
                ? "{$count} tagihan bulanan baru berhasil dibuat mengikuti tanggal mulai sewa masing-masing penghuni."
                : 'Semua tagihan jatuh tempo untuk periode berjalan sudah tersedia.');
    }

    public function generateForRental(Rental $rental, BillGeneratorService $billGenerator): RedirectResponse
    {
        if ($rental->status !== 'active') {
            return back()->with('error', 'Tagihan hanya dapat dibuat untuk kontrak sewa yang masih aktif.');
        }

        $bill = $billGenerator->generateNextBill($rental);

        return redirect()
            ->route('admin.tenants.show', $rental->tenant_id)
            ->with('success', "Tagihan periode {$bill->period_start->format('d M Y')} berhasil dibuat.");
    }

    public function updateBillStatus(Request $request, Bill $bill): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['unpaid', 'paid', 'cancelled'])],
        ]);

        $bill->update([
            'status' => $validated['status'],
            'paid_at' => $validated['status'] === 'paid' ? ($bill->paid_at ?? now()) : null,
        ]);

        return back()->with('success', "Status tagihan #{$bill->id} berhasil diperbarui.");
    }

    public function payments(): View
    {
        $payments = Payment::query()
            ->with(['bill.rental.tenant', 'bill.rental.room.roomType.property'])
            ->latest()
            ->get();

        return view('admin.billing.payments', compact('payments'));
    }
}
