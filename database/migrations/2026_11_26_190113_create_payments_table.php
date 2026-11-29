
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Tagihan yang sedang dibayar.
            $table->foreignId('bill_id')
                ->constrained('bills')
                ->restrictOnDelete();

            // ID pesanan unik untuk Midtrans.
            $table->string('order_id', 100)->unique();

            // ID transaksi dari Midtrans.
            $table->string('transaction_id', 100)
                ->nullable()
                ->unique();

            // Nominal pembayaran dalam Rupiah.
            $table->unsignedBigInteger('amount');

            // Status internal percobaan pembayaran.
            $table->enum('status', [
                'pending',
                'success',
                'failed',
                'expired',
                'cancelled',
            ])->default('pending');

            // Informasi status dari Midtrans.
            $table->string('transaction_status', 50)->nullable();
            $table->string('fraud_status', 30)->nullable();
            $table->string('payment_type', 50)->nullable();

            // Data Snap Midtrans.
            $table->text('snap_token')->nullable();
            $table->text('redirect_url')->nullable();

            // Waktu pembayaran berhasil.
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['bill_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
