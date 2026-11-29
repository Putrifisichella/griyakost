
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
        Schema::create('payment_notifications', function (Blueprint $table) {
            $table->id();

            // Pembayaran yang menerima notifikasi.
            $table->foreignId('payment_id')
                ->constrained('payments')
                ->restrictOnDelete();

            // Hash payload untuk identifikasi notifikasi.
            $table->string('payload_hash', 64);

            // Data mentah notifikasi Midtrans.
            $table->json('payload');

            // Hasil verifikasi keaslian notifikasi.
            $table->boolean('signature_verified')->default(false);

            // Waktu notifikasi berhasil diproses.
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->index(['payment_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_notifications');
    }
};
