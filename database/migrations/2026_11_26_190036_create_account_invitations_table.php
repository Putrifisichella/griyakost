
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
        Schema::create('account_invitations', function (Blueprint $table) {
            $table->id();

            // Satu pengajuan hanya boleh memiliki satu undangan.
            $table->foreignId('application_id')
                ->unique()
                ->constrained('rental_applications')
                ->cascadeOnDelete();

            // Admin yang membuat undangan.
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Token disimpan dalam bentuk hash, bukan token asli.
            $table->string('token_hash', 64)->unique();

            // Masa berlaku undangan.
            $table->timestamp('expires_at');

            // Waktu token berhasil digunakan.
            $table->timestamp('used_at')->nullable();

            $table->timestamps();

            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_invitations');
    }
};
