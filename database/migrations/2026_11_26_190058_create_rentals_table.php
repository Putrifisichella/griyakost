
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
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();

            // Penyewa yang melakukan penyewaan.
            $table->foreignId('tenant_id')
                ->constrained('tenants')
                ->restrictOnDelete();

            // Unit kamar yang disewa.
            $table->foreignId('room_id')
                ->constrained('rooms')
                ->restrictOnDelete();

            // Harga sewa bulanan saat kontrak dibuat.
            // Disimpan sebagai snapshot agar perubahan
            // harga tipe kamar tidak mengubah harga sewa lama.
            $table->unsignedBigInteger('monthly_rent');

            // Periode penyewaan.
            $table->date('start_date');
            $table->date('end_date')->nullable();

            // Status penyewaan.
            $table->enum('status', [
                'active',
                'completed',
                'cancelled',
            ])->default('active');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['room_id', 'status']);
            $table->index(['tenant_id', 'status']);
            $table->index(['start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
