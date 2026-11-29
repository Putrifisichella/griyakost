<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\PaymentNotification;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class PaymentGatewayService
{
    public function isLiveGatewayConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'));
    }

    public function initiatePayment(Bill $bill, User $user): Payment
    {
        if ($bill->status !== 'unpaid') {
            throw new RuntimeException('Tagihan ini tidak lagi berstatus belum lunas.');
        }

        $orderId = 'GK-' . $bill->id . '-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));

        $payment = Payment::create([
            'bill_id' => $bill->id,
            'order_id' => $orderId,
            'amount' => $bill->amount,
            'status' => 'pending',
            'transaction_status' => 'pending',
        ]);

        if ($this->isLiveGatewayConfigured()) {
            $snapUrl = config('services.midtrans.is_production')
                ? 'https://app.midtrans.com/snap/v1/transactions'
                : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

            $response = Http::withBasicAuth((string) config('services.midtrans.server_key'), '')
                ->acceptJson()
                ->post($snapUrl, [
                    'transaction_details' => [
                        'order_id' => $payment->order_id,
                        'gross_amount' => $payment->amount,
                    ],
                    'customer_details' => [
                        'first_name' => $user->name,
                        'phone' => $user->whatsapp_number,
                        'email' => $user->email ?: 'penghuni@griyakost.local',
                    ],
                ]);

            if ($response->successful()) {
                $data = $response->json();

                $payment->update([
                    'snap_token' => $data['token'] ?? null,
                    'redirect_url' => $data['redirect_url'] ?? null,
                ]);
            }
        }

        if (! $payment->redirect_url) {
            $payment->update([
                'redirect_url' => route('tenant.payments.checkout', $payment),
            ]);
        }

        return $payment->fresh();
    }

    public function handleNotification(array $payload, bool $trustedInternalSimulation = false): ?Payment
    {
        $orderId = (string) ($payload['order_id'] ?? '');

        if ($orderId === '') {
            return null;
        }

        $payment = Payment::query()->where('order_id', $orderId)->first();

        if (! $payment) {
            return null;
        }

        $signatureVerified = $trustedInternalSimulation || $this->verifyMidtransSignature($payload);
        $payloadHash = hash('sha256', json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '');

        return DB::transaction(function () use ($payment, $payload, $payloadHash, $signatureVerified): Payment {
            $lockedPayment = Payment::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();

            PaymentNotification::create([
                'payment_id' => $lockedPayment->id,
                'payload_hash' => $payloadHash,
                'payload' => $payload,
                'signature_verified' => $signatureVerified,
                'processed_at' => $signatureVerified ? now() : null,
            ]);

            if (! $signatureVerified) {
                return $lockedPayment;
            }

            $transactionStatus = (string) ($payload['transaction_status'] ?? 'pending');
            $fraudStatus = isset($payload['fraud_status']) ? (string) $payload['fraud_status'] : null;
            $mappedStatus = $this->mapGatewayStatus($transactionStatus, $fraudStatus);

            $lockedPayment->update([
                'transaction_id' => $payload['transaction_id'] ?? $lockedPayment->transaction_id,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'payment_type' => $payload['payment_type'] ?? $lockedPayment->payment_type,
                'status' => $mappedStatus,
                'paid_at' => $mappedStatus === 'success' ? ($lockedPayment->paid_at ?? now()) : $lockedPayment->paid_at,
            ]);

            if ($mappedStatus === 'success') {
                $bill = Bill::query()->whereKey($lockedPayment->bill_id)->lockForUpdate()->firstOrFail();

                if ($bill->status === 'unpaid') {
                    $bill->update([
                        'status' => 'paid',
                        'paid_at' => $lockedPayment->paid_at ?? now(),
                    ]);
                }
            }

            return $lockedPayment->fresh();
        });
    }

    private function verifyMidtransSignature(array $payload): bool
    {
        $serverKey = (string) config('services.midtrans.server_key');

        if ($serverKey === '') {
            return false;
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, $signatureKey);
    }

    private function mapGatewayStatus(string $transactionStatus, ?string $fraudStatus): string
    {
        return match ($transactionStatus) {
            'capture' => $fraudStatus === 'challenge' ? 'pending' : 'success',
            'settlement' => 'success',
            'pending' => 'pending',
            'expire' => 'expired',
            'cancel' => 'cancelled',
            'deny', 'failure' => 'failed',
            default => 'pending',
        };
    }
}
