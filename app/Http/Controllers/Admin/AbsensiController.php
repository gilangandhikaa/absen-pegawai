<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // ✅ Import PDF Facade

class AbsensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Authorization: Hanya admin yang bisa akses
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        // Query dasar
        $query = Attendance::with('user')->latest();

        // Filter berdasarkan tanggal
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Filter berdasarkan user/pegawai
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            if ($request->status === 'hadir') {
                $query->whereNotNull('check_in');
            } elseif ($request->status === 'sudah_pulang') {
                $query->whereNotNull('check_out');
            } elseif ($request->status === 'belum_absen') {
                $query->whereNull('check_in');
            }
        }

        // Filter berdasarkan status terlambat
        if ($request->filled('is_late')) {
            $query->where('is_late', $request->is_late === 'yes');
        }

        // Pagination
        $attendances = $query->paginate(15)->withQueryString();

        // Ambil semua pegawai untuk dropdown filter
        $pegawais = User::where('role', 'pegawai')->orderBy('name')->get();

        // Statistik
        $stats = $this->getStatistics($request);

        return view('admin.absensi.index', compact('attendances', 'pegawais', 'stats', 'request'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Attendance $attendance)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        return view('admin.absensi.show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance $attendance)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        return view('admin.absensi.edit', compact('attendance'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Attendance $attendance)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        // Validasi
        $request->validate([
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'is_late' => 'boolean',
            'notes' => 'nullable|string|max:500',
        ]);

        // Siapkan data
        $data = [];

        if ($request->filled('check_in')) {
            $data['check_in'] = Carbon::parse($attendance->created_at->format('Y-m-d') . ' ' . $request->check_in, 'Asia/Jakarta');
        }

        if ($request->filled('check_out')) {
            $data['check_out'] = Carbon::parse($attendance->created_at->format('Y-m-d') . ' ' . $request->check_out, 'Asia/Jakarta');
        }

        if ($request->has('is_late')) {
            $data['is_late'] = $request->boolean('is_late');
        }

        if ($request->filled('notes')) {
            $data['notes'] = $request->notes;
        }

        $attendance->update($data);

        return redirect()->route('admin.absensi.index')
            ->with('success', 'Data absensi berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendance $attendance)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        $attendance->delete();

        return redirect()->route('admin.absensi.index')
            ->with('success', 'Data absensi berhasil dihapus');
    }

    /**
     * Export to Excel
     */
    public function exportExcel(Request $request)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        $query = Attendance::with('user')->latest();

        // Terapkan filter
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $attendances = $query->get();

        $filename = 'data_absensi_' . Carbon::now('Asia/Jakarta')->format('Y-m-d_His') . '.xlsx';

        return response()->streamDownload(function () use ($attendances) {
            $output = fopen('php://output', 'w');

            // Header
            fputcsv($output, [
                'No',
                'Tanggal',
                'Nama Pegawai',
                'Email',
                'Jam Masuk',
                'Jam Keluar',
                'Status',
                'Durasi Kerja',
                'Terlambat',
                'Keterangan'
            ]);

            // Data
            $no = 1;
            foreach ($attendances as $attendance) {
                $checkIn = $attendance->check_in ? Carbon::parse($attendance->check_in, 'Asia/Jakarta') : null;
                $checkOut = $attendance->check_out ? Carbon::parse($attendance->check_out, 'Asia/Jakarta') : null;

                $status = $attendance->check_out ? 'Sudah Pulang' :
                    ($attendance->check_in ? 'Hadir' : 'Belum Absen');

                $terlambat = $attendance->is_late ? 'Ya' : 'Tidak';

                $durasi = '-';
                if ($checkIn && $checkOut) {
                    $hours = $checkIn->diffInHours($checkOut);
                    $minutes = $checkIn->diffInMinutes($checkOut) % 60;
                    $durasi = "{$hours} jam {$minutes} menit";
                }

                $keterangan = $attendance->notes ?? '-';

                fputcsv($output, [
                    $no++,
                    $attendance->created_at->format('d/m/Y'),
                    $attendance->user->name ?? 'N/A',
                    $attendance->user->email ?? 'N/A',
                    $checkIn ? $checkIn->format('H:i') : '-',
                    $checkOut ? $checkOut->format('H:i') : '-',
                    $status,
                    $durasi,
                    $terlambat,
                    $keterangan,
                ]);
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Export to PDF
     */
    public function exportPdf(Request $request)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        $query = Attendance::with('user')->latest();

        // Terapkan filter
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $attendances = $query->get();
        $stats = $this->getStatistics($request);
        
        // ✅ Passing user untuk footer
        $user = auth()->user();

        // ✅ PERBAIKAN UTAMA: Ganti 'absensi.pdf' → 'admin.absensi.pdf'
        // Path sesuai dengan struktur direktori: resources/views/admin/absensi/pdf.blade.php
        $pdf = Pdf::loadView('admin.absensi.pdf', compact('attendances', 'stats', 'user'))
            ->setPaper('a4', 'landscape');

        $filename = 'data_absensi_' . Carbon::now('Asia/Jakarta')->format('Y-m-d_His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Rekap per Pegawai
     */
    public function rekapPegawai(Request $request)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        // Query dasar untuk pegawai
        $query = User::where('role', 'pegawai')->orderBy('name');

        // Filter berdasarkan rentang tanggal jika ada
        $dateFrom = $request->filled('date_from') ? $request->date_from : null;
        $dateTo = $request->filled('date_to') ? $request->date_to : null;

        // Ambil semua pegawai
        $pegawais = $query->get();

        // Hitung statistik untuk setiap pegawai
        foreach ($pegawais as $pegawai) {
            $attendanceQuery = $pegawai->attendances();

            if ($dateFrom && $dateTo) {
                $attendanceQuery->whereBetween('created_at', [$dateFrom, $dateTo]);
            }

            // Hitung total absen (record attendance)
            $totalAbsen = $attendanceQuery->clone()->count();

            // Hitung hadir (check_in tidak null)
            $hadir = $attendanceQuery->clone()->whereNotNull('check_in')->count();

            // Hitung terlambat
            $terlambat = $attendanceQuery->clone()->where('is_late', true)->count();

            // Tambahkan ke objek pegawai
            $pegawai->total_absen = $totalAbsen;
            $pegawai->hadir = $hadir;
            $pegawai->terlambat = $terlambat;
        }

        return view('admin.absensi.rekap-pegawai', compact('pegawais', 'request'));
    }

    /**
     * Export Rekap Pegawai
     */
    public function exportRekapPegawai(Request $request)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        // Query dasar untuk pegawai
        $query = User::where('role', 'pegawai')->orderBy('name');

        // Filter berdasarkan rentang tanggal jika ada
        $dateFrom = $request->filled('date_from') ? $request->date_from : null;
        $dateTo = $request->filled('date_to') ? $request->date_to : null;

        // Ambil semua pegawai
        $pegawais = $query->get();

        // Hitung statistik untuk setiap pegawai
        foreach ($pegawais as $pegawai) {
            $attendanceQuery = $pegawai->attendances();

            if ($dateFrom && $dateTo) {
                $attendanceQuery->whereBetween('created_at', [$dateFrom, $dateTo]);
            }

            // Hitung total absen (record attendance)
            $totalAbsen = $attendanceQuery->clone()->count();

            // Hitung hadir (check_in tidak null)
            $hadir = $attendanceQuery->clone()->whereNotNull('check_in')->count();

            // Hitung terlambat
            $terlambat = $attendanceQuery->clone()->where('is_late', true)->count();

            // Tambahkan ke objek pegawai
            $pegawai->total_absen = $totalAbsen;
            $pegawai->hadir = $hadir;
            $pegawai->terlambat = $terlambat;
        }

        $filename = 'rekap_absensi_pegawai_' . Carbon::now('Asia/Jakarta')->format('Y-m-d_His') . '.xlsx';

        return response()->streamDownload(function () use ($pegawais) {
            $output = fopen('php://output', 'w');

            // Header
            fputcsv($output, [
                'No',
                'Nama Pegawai',
                'Email',
                'Total Absen',
                'Hadir',
                'Terlambat',
                'Persentase Kehadiran'
            ]);

            // Data
            $no = 1;
            foreach ($pegawais as $pegawai) {
                $persentase = $pegawai->total_absen > 0
                    ? round(($pegawai->hadir / $pegawai->total_absen) * 100, 2)
                    : 0;

                fputcsv($output, [
                    $no++,
                    $pegawai->name,
                    $pegawai->email,
                    $pegawai->total_absen,
                    $pegawai->hadir,
                    $pegawai->terlambat,
                    $persentase . '%'
                ]);
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Get Statistics (Private)
     */
    private function getStatistics($request)
    {
        $query = Attendance::query();

        // Terapkan filter yang sama seperti query utama
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $total = $query->count();
        $hadir = $query->clone()->whereNotNull('check_in')->count();
        $sudahPulang = $query->clone()->whereNotNull('check_out')->count();
        $terlambat = $query->clone()->where('is_late', true)->count();
        $belumAbsen = $total - $hadir;

        $persentase = $total > 0 ? round(($hadir / $total) * 100, 2) : 0;

        return [
            'total' => $total,
            'hadir' => $hadir,
            'sudah_pulang' => $sudahPulang,
            'terlambat' => $terlambat,
            'belum_absen' => $belumAbsen,
            'persentase' => $persentase,
        ];
    }
}