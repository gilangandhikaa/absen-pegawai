<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Add role and additional columns to users table for attendance system
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Role & Status
            $table->enum('role', ['admin', 'pegawai'])
                  ->default('pegawai')
                  ->after('email')
                  ->index('users_role_index');
            
            $table->boolean('is_active')
                  ->default(true)
                  ->after('role')
                  ->index('users_active_index');

            // Profile Information
            $table->string('phone')
                  ->nullable()
                  ->after('password');
            
            $table->text('address')
                  ->nullable()
                  ->after('phone');
            
            $table->string('profile_picture')
                  ->nullable()
                  ->after('address');

            // Preferences
            $table->string('timezone')
                  ->default('Asia/Jakarta')
                  ->after('profile_picture');
            
            $table->string('language')
                  ->default('id')
                  ->after('timezone');

            // Notifications
            $table->boolean('notification_email')
                  ->default(true)
                  ->after('language');
            
            $table->boolean('notification_absen')
                  ->default(true)
                  ->after('notification_email');

            // Security & Tracking
            $table->timestamp('password_changed_at')
                  ->nullable()
                  ->after('remember_token');
            
            $table->timestamp('last_login_at')
                  ->nullable()
                  ->after('password_changed_at');
            
            $table->text('deactivation_reason')
                  ->nullable()
                  ->after('is_active');
            
            $table->timestamp('deactivated_at')
                  ->nullable()
                  ->after('deactivation_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'is_active',
                'phone',
                'address',
                'profile_picture',
                'timezone',
                'language',
                'notification_email',
                'notification_absen',
                'password_changed_at',
                'last_login_at',
                'deactivation_reason',
                'deactivated_at',
            ]);
        });
    }
};