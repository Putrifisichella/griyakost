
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
        Schema::create('bills', function (Blueprint $table) {
            $table->id();

            // Penyewaan yang menghasilkan tagihan.
            $table->foreignId('rental_id')
                ->constrained('rentals')
                ->restrictOnDelete();

            // Periode tagihan.
            $table->date('period_start');
            $table->date('period_end');

            // Tanggal jatuh tempo.
            $table->date('due_date');

            // Nominal tagihan dalam Rupiah.
            $table->unsignedBigInteger('amount');

            // Status pembayaran tagihan.
            $table->enum('status', [
                'unpaid',
                'paid',
                'cancelled',
            ])->default('unpaid');

            // Waktu pembayaran berhasil dikonfirmasi.
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            // Satu periode sewa hanya boleh memiliki
            // satu tagihan untuk rental yang sama.
            $table->unique(
                ['rental_id', 'period_start'],
                'bills_rental_period_unique'
            );

            $table->index(['status', 'due_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};