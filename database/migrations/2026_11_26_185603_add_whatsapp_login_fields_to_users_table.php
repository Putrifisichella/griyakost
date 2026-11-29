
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
        Schema::table('users', function (Blueprint $table) {
            // Nomor WhatsApp untuk login
            $table->string('whatsapp_number', 20)
                ->nullable()
                ->unique()
                ->after('email');

            // Hak akses pengguna
            $table->enum('role', ['admin', 'tenant'])
                ->default('tenant')
                ->after('whatsapp_number');

            // Email tidak wajib karena login menggunakan WhatsApp
            $table->string('email')->nullable()->change();

            // Email tetap unik jika diisi
            // Indeks unique bawaan Laravel dipertahankan.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['whatsapp_number']);
            $table->dropColumn(['whatsapp_number', 'role']);

            $table->string('email')->nullable(false)->change();
        });
    }
};