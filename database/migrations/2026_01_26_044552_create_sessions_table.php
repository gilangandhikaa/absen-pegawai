<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Sessions table untuk menyimpan user session data
     * Digunakan untuk: authentication, CSRF protection, flash messages
     * 
     * Note: Untuk production dengan high traffic, pertimbangkan Redis/Memcached
     */
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            // Session ID - Primary key
            $table->string('id')->primary(); // Session identifier (32-40 chars)

            // User relationship
            $table->foreignId('user_id')->nullable()->index(); // Authenticated user ID
            // Foreign key constraint (optional, uncomment if needed)
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Session metadata
            $table->string('ip_address', 45)->nullable(); // IPv6 compatible (max 45 chars)
            $table->text('user_agent')->nullable(); // Browser/device info
            $table->longText('payload'); // Encrypted session data (serialized)

            // Activity tracking
            $table->integer('last_activity')->index(); // Unix timestamp of last activity
            
            // Additional indexes untuk performance optimization
            $table->index('user_id'); // Optimasi untuk user session queries
            $table->index('last_activity'); // Optimasi untuk garbage collection
            
            // Optional: Security fields (uncomment jika diperlukan)
            /*
            $table->string('device_id')->nullable(); // Device fingerprint
            $table->string('device_name')->nullable(); // Device name (e.g., "Chrome on Windows")
            $table->boolean('is_remembered')->default(false); // Remember me session
            $table->timestamp('created_at')->nullable(); // Session creation time
            $table->timestamp('expires_at')->nullable(); // Session expiration time
            */
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};