<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Tambah kolom check_in jika belum ada
            if (!Schema::hasColumn('attendances', 'check_in')) {
                $table->timestamp('check_in')->nullable()->after('user_id');
            }
            
            // Tambah kolom check_out jika belum ada
            if (!Schema::hasColumn('attendances', 'check_out')) {
                $table->timestamp('check_out')->nullable()->after('check_in');
            }
            
            // Tambah kolom is_late jika belum ada
            if (!Schema::hasColumn('attendances', 'is_late')) {
                $table->boolean('is_late')->default(false)->after('check_out');
            }
            
            // Tambah kolom notes jika belum ada
            if (!Schema::hasColumn('attendances', 'notes')) {
                $table->text('notes')->nullable()->after('is_late');
            }
            
            // Tambah kolom leave_type jika belum ada
            if (!Schema::hasColumn('attendances', 'leave_type')) {
                $table->string('leave_type')->nullable()->after('notes');
            }
            
            // Tambah kolom leave_reason jika belum ada
            if (!Schema::hasColumn('attendances', 'leave_reason')) {
                $table->text('leave_reason')->nullable()->after('leave_type');
            }
            
            // Tambah kolom leave_attachment jika belum ada
            if (!Schema::hasColumn('attendances', 'leave_attachment')) {
                $table->string('leave_attachment')->nullable()->after('leave_reason');
            }
            
            // Tambah kolom leave_status jika belum ada
            if (!Schema::hasColumn('attendances', 'leave_status')) {
                $table->enum('leave_status', ['pending', 'approved', 'rejected'])
                      ->default('pending')
                      ->after('leave_attachment');
            }
        });

        // Tambah index hanya jika belum ada (diluar closure Blueprint)
        $this->addIndexIfNotExists('attendances', 'attendances_is_late_index', ['is_late']);
        $this->addIndexIfNotExists('attendances', 'attendances_leave_type_index', ['leave_type']);
        $this->addIndexIfNotExists('attendances', 'attendances_user_date_index', ['user_id', 'created_at']);
        $this->addIndexIfNotExists('attendances', 'attendances_created_at_index', ['created_at']);
        $this->addIndexIfNotExists('attendances', 'attendances_time_range_index', ['check_in', 'check_out']);
    }

    /**
     * Helper method untuk menambah index hanya jika belum ada
     */
    private function addIndexIfNotExists($table, $indexName, $columns)
    {
        $existingIndexes = DB::select("
            SELECT INDEX_NAME 
            FROM INFORMATION_SCHEMA.STATISTICS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = ?
            AND INDEX_NAME = ?
        ", [$table, $indexName]);

        if (empty($existingIndexes)) {
            Schema::table($table, function (Blueprint $tableUse) use ($indexName, $columns) {
                $tableUse->index($columns, $indexName);
            });
        }
    }

    public function down(): void
    {
        // Hapus index
        $indexes = [
            'attendances_is_late_index',
            'attendances_leave_type_index',
            'attendances_user_date_index',
            'attendances_created_at_index',
            'attendances_time_range_index',
        ];

        foreach ($indexes as $index) {
            $existing = DB::select("
                SELECT INDEX_NAME 
                FROM INFORMATION_SCHEMA.STATISTICS 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'attendances'
                AND INDEX_NAME = ?
            ", [$index]);

            if (!empty($existing)) {
                Schema::table('attendances', function (Blueprint $table) use ($index) {
                    $table->dropIndex($index);
                });
            }
        }
    }
};