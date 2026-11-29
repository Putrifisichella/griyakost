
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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();

            // Satu akun hanya memiliki satu profil penyewa.
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            // Satu pengajuan hanya dapat menghasilkan
            // satu profil penyewa.
            $table->foreignId('application_id')
                ->unique()
                ->constrained('rental_applications')
                ->restrictOnDelete();

            $table->string('full_name', 150);
            $table->string('whatsapp_number', 20);

            $table->text('address')->nullable();

            $table->date('date_of_birth')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
