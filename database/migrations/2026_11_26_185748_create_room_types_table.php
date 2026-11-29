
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
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();

            $table->foreignId('property_id')
                ->constrained('properties')
                ->cascadeOnDelete();

            $table->string('name', 100);
            $table->string('slug', 120);

            $table->text('description')->nullable();

            // Harga sewa bulanan dalam Rupiah
            $table->unsignedBigInteger('monthly_price');

            // Daftar fasilitas dalam format JSON
            $table->json('facilities')->nullable();

            $table->unsignedSmallInteger('capacity')->default(1);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Nama tipe kamar tidak boleh duplikat
            // dalam properti yang sama.
            $table->unique(['property_id', 'slug']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};
