<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use App\Services\PaymentGatewayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class PaymentController extends Controller
{
    public function store(Request $request, Bill $bill, PaymentGatewayService $paymentGateway): RedirectResponse
    {
        $tenant = $request->user()->tenant;

        abort_unless(
            $tenant && $bill->rental && $bill->rental->tenant_id === $tenant->id,
            403
        );

        try {
            $payment = $paymentGateway->initiatePayment($bill, $request->user());
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        if ($payment->redirect_url && str_starts_with($payment->redirect_url, 'http')) {
            return redirect()->away($payment->redirect_url);
        }

        return redirect()->route('tenant.payments.checkout', $payment);
    }

    public function checkout(Request $request, Payment $payment, PaymentGatewayService $paymentGateway): View|RedirectResponse
    {
        $tenant = $request->user()->tenant;
        $payment->load('bill.rental.room.roomType.property');

        abort_unless(
            $tenant && $payment->bill?->rental?->tenant_id === $tenant->id,
            403
        );

        if ($payment->status === 'success') {
            return redirect()
                ->route('tenant.bills.show', $payment->bill)
                ->with('success', 'Pembayaran untuk tagihan ini sudah berhasil diverifikasi.');
        }

        return view('tenant.payments.checkout', [
            'payment' => $payment,
            'bill' => $payment->bill,
            'isLiveGateway' => $paymentGateway->isLiveGatewayConfigured(),
        ]);
    }

    public function complete(Request $request, Payment $payment, PaymentGatewayService $paymentGateway): RedirectResponse
    {
        $tenant = $request->user()->tenant;
        $payment->load('bill.rental');

        abort_unless(
            $tenant && $payment->bill?->rental?->tenant_id === $tenant->id,
            403
        );

        if ($paymentGateway->isLiveGatewayConfigured()) {
            abort(403, 'Konfirmasi manual tidak tersedia saat payment gateway produksi aktif.');
        }

        $validated = $request->validate([
            'payment_type' => ['required', 'in:qris,bank_transfer,gopay'],
            'outcome' => ['required', 'in:settlement,expire,cancel'],
        ]);

        $paymentGateway->handleNotification([
            'order_id' => $payment->order_id,
            'transaction_id' => 'SIM-' . strtoupper(uniqid()),
            'transaction_status' => $validated['outcome'],
            'payment_type' => $validated['payment_type'],
            'gross_amount' => (string) $payment->amount,
            'status_code' => $validated['outcome'] === 'settlement' ? '200' : '202',
        ], trustedInternalSimulation: true);

        $message = $validated['outcome'] === 'settlement'
            ? 'Pembayaran berhasil diverifikasi! Status tagihan telah diperbarui menjadi Lunas.'
            : 'Status transaksi diperbarui.';

        return redirect()
            ->route('tenant.bills.show', $payment->bill)
            ->with($validated['outcome'] === 'settlement' ? 'success' : 'error', $message);
    }
}
