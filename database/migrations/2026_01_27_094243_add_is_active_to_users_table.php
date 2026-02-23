<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom is_active dengan default true (aktif)
            $table->boolean('is_active')
                  ->default(true)
                  ->after('role')
                  ->comment('Status akun: true = aktif, false = nonaktif');
            
            // Kolom tambahan yang sering dibutuhkan (opsional tapi direkomendasikan)
            $table->string('phone')->nullable()->after('email');
            $table->text('address')->nullable()->after('phone');
            $table->string('profile_picture')->nullable()->after('address');
            $table->timestamp('last_login_at')->nullable()->after('updated_at');
            $table->timestamp('deactivated_at')->nullable()->after('last_login_at');
            $table->text('deactivation_reason')->nullable()->after('deactivated_at');
        });
    }

    /**
     * Rollback migrasi.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_active',
                'phone',
                'address',
                'profile_picture',
                'last_login_at',
                'deactivated_at',
                'deactivation_reason'
            ]);
        });
    }
};