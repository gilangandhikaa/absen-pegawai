<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     * 
     * Membuat tabel absensi dengan struktur modern untuk sistem kehadiran
     * 
     * Struktur tabel:
     * - id: Primary key
     * - user_id: ID pegawai yang melakukan absen
     * - check_in: Waktu absen masuk (tanggal + jam)
     * - check_out: Waktu absen pulang (tanggal + jam)
     * - is_late: Status terlambat (true/false)
     * - notes: Catatan/keterangan tambahan
     * - leave_type: Jenis izin (sakit, izin, cuti)
     * - leave_reason: Alasan izin
     * - leave_attachment: Lampiran dokumen izin
     * - leave_status: Status pengajuan izin
     * - timestamps: created_at (tanggal absen), updated_at
     */
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            // Relasi ke user (pegawai)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete()
                  ->comment('ID pegawai yang melakukan absen');

            // Waktu absen masuk dan pulang
            $table->timestamp('check_in')
                  ->nullable()
                  ->comment('Waktu absen masuk (tanggal + jam)');
            $table->timestamp('check_out')
                  ->nullable()
                  ->comment('Waktu absen pulang (tanggal + jam)');

            // Status kehadiran
            $table->boolean('is_late')
                  ->default(false)
                  ->index('attendances_is_late_index')
                  ->comment('Status terlambat (true = terlambat, false = tepat waktu)');

            // Catatan tambahan
            $table->text('notes')
                  ->nullable()
                  ->comment('Catatan/keterangan tambahan dari pegawai');

            // ========== FITUR PERMINTAAN CUTIZIN (Optional - Untuk Implementasi Mendatang) ==========
            $table->string('leave_type')
                  ->nullable()
                  ->index('attendances_leave_type_index')
                  ->comment('Jenis izin: sakit, izin, cuti, atau null jika hadir');
            $table->text('leave_reason')
                  ->nullable()
                  ->comment('Alasan izin/cuti/sakit');
            $table->string('leave_attachment')
                  ->nullable()
                  ->comment('Path file lampiran (surat dokter, dll)');
            $table->enum('leave_status', ['pending', 'approved', 'rejected'])
                  ->default('pending')
                  ->comment('Status pengajuan: pending, approved, rejected');
            // ======================================================================================

            // Timestamps otomatis
            $table->timestamps(); // created_at = tanggal absen, updated_at = terakhir diupdate

            // Index untuk optimasi query
            $table->index(['user_id', 'created_at'], 'attendances_user_date_index'); // Query by pegawai + tanggal
            $table->index('created_at', 'attendances_created_at_index'); // Query by tanggal
            $table->index(['check_in', 'check_out'], 'attendances_time_range_index'); // Query by range waktu
        });
    }

    /**
     * Kembalikan migrasi (rollback).
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};