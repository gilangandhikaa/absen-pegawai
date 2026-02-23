<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // ✅ Import PDF Facade

class LaporanController extends Controller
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

        // Query dasar dengan relasi user
        $query = Attendance::with('user')->latest();

        // Filter berdasarkan tanggal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter berdasarkan pegawai
        if ($request->filled('pegawai_id')) {
            $query->where('user_id', $request->pegawai_id);
        }

        // Filter berdasarkan status kehadiran
        if ($request->filled('status')) {
            if ($request->status === 'hadir') {
                $query->whereNotNull('check_in');
            } elseif ($request->status === 'belum_absen') {
                $query->whereNull('check_in');
            } elseif ($request->status === 'sudah_pulang') {
                $query->whereNotNull('check_out');
            }
        }

        // Pagination
        $attendances = $query->paginate(15)->withQueryString();

        // Data untuk filter dropdown
        $pegawais = User::where('role', 'pegawai')->orderBy('name')->get();

        // Statistik
        $stats = $this->getStatistics($request);

        return view('admin.laporan.index', compact('attendances', 'pegawais', 'stats', 'request'));
    }

    /**
     * Get statistics for the report
     */
    private function getStatistics($request)
    {
        $query = Attendance::query();

        // Apply same filters as main query
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('pegawai_id')) {
            $query->where('user_id', $request->pegawai_id);
        }

        $totalAbsensi = $query->count();
        $totalHadir = $query->whereNotNull('check_in')->count();
        $totalSudahPulang = $query->whereNotNull('check_out')->count();
        $totalTerlambat = $query->whereNotNull('check_in')
            ->whereTime('check_in', '>', '08:00')
            ->count();

        return [
            'total_absensi' => $totalAbsensi,
            'total_hadir' => $totalHadir,
            'total_sudah_pulang' => $totalSudahPulang,
            'total_terlambat' => $totalTerlambat,
            'persentase_hadir' => $totalAbsensi > 0 ? round(($totalHadir / $totalAbsensi) * 100, 2) : 0,
        ];
    }

    /**
     * Filter laporan dengan AJAX (optional)
     */
    public function filter(Request $request)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        $query = Attendance::with('user')->latest();

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('pegawai_id')) {
            $query->where('user_id', $request->pegawai_id);
        }

        $attendances = $query->paginate(15);

        if ($request->ajax()) {
            return view('admin.laporan.partials.table', compact('attendances'))->render();
        }

        return redirect()->route('admin.laporan.index', $request->all());
    }

    /**
     * Export laporan ke Excel
     */
    public function exportExcel(Request $request)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        // Query data
        $query = Attendance::with('user')->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('pegawai_id')) {
            $query->where('user_id', $request->pegawai_id);
        }

        $attendances = $query->get();

        // Format filename
        $filename = 'laporan_absensi_' . now()->format('Y-m-d_His') . '.xlsx';

        // Return Excel file
        return response()->streamDownload(function () use ($attendances) {
            // Output CSV format
            $output = fopen('php://output', 'w');
            
            // Header
            fputcsv($output, [
                'No',
                'Nama Pegawai',
                'Email',
                'Tanggal',
                'Jam Masuk',
                'Jam Keluar',
                'Status',
                'Durasi Kerja',
                'Terlambat'
            ]);

            // Data
            $no = 1;
            foreach ($attendances as $attendance) {
                $checkIn = $attendance->check_in ? Carbon::parse($attendance->check_in, 'Asia/Jakarta') : null;
                $checkOut = $attendance->check_out ? Carbon::parse($attendance->check_out, 'Asia/Jakarta') : null;
                
                $status = $attendance->check_out ? 'Sudah Pulang' : 
                         ($attendance->check_in ? 'Hadir' : 'Belum Absen');
                
                $terlambat = $checkIn && $checkIn->format('H:i') > '08:00' ? 'Ya' : 'Tidak';
                
                $durasi = '-';
                if ($checkIn && $checkOut) {
                    $hours = $checkIn->diffInHours($checkOut);
                    $minutes = $checkIn->diffInMinutes($checkOut) % 60;
                    $durasi = "{$hours} jam {$minutes} menit";
                }

                fputcsv($output, [
                    $no++,
                    $attendance->user->name ?? 'N/A',
                    $attendance->user->email ?? 'N/A',
                    $attendance->created_at->format('d/m/Y'),
                    $checkIn ? $checkIn->format('H:i') : '-',
                    $checkOut ? $checkOut->format('H:i') : '-',
                    $status,
                    $durasi,
                    $terlambat
                ]);
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Export laporan ke PDF
     */
    public function exportPdf(Request $request)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        $query = Attendance::with('user')->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('pegawai_id')) {
            $query->where('user_id', $request->pegawai_id);
        }

        $attendances = $query->get();
        $stats = $this->getStatistics($request);
        
        // ✅ Passing user untuk footer
        $user = auth()->user();

        // ✅ PERBAIKAN UTAMA: Ganti 'laporan.pdf' → 'admin.laporan.pdf'
        // Path sesuai dengan struktur direktori: resources/views/admin/laporan/pdf.blade.php
        $pdf = Pdf::loadView('admin.laporan.pdf', compact('attendances', 'stats', 'request', 'user'))
            ->setPaper('a4', 'landscape');

        $filename = 'laporan_absensi_' . now()->format('Y-m-d_His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Cetak laporan (preview)
     */
    public function cetak(Request $request)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        $query = Attendance::with('user')->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('pegawai_id')) {
            $query->where('user_id', $request->pegawai_id);
        }

        $attendances = $query->get();
        $stats = $this->getStatistics($request);

        return view('admin.laporan.cetak', compact('attendances', 'stats', 'request'));
    }

    /**
     * Get rekap per pegawai
     */
    public function rekapPegawai(Request $request)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        // Get filter parameters
        $bulan = $request->filled('bulan') ? $request->bulan : now()->month;
        $tahun = $request->filled('tahun') ? $request->tahun : now()->year;

        // ✅ PERBAIKAN #1: Gunakan date range dengan timezone yang benar
        $startDate = Carbon::create($tahun, $bulan, 1, 0, 0, 0, 'Asia/Jakarta');
        $endDate = $startDate->copy()->endOfMonth();

        // Query untuk data pegawai dengan pagination
        $query = User::where('role', 'pegawai')
            ->withCount([
                'attendances as total_absen' => function($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                },
                'attendances as hadir' => function($q) use ($startDate, $endDate) {
                    $q->whereNotNull('check_in')
                      ->whereBetween('created_at', [$startDate, $endDate]);
                },
                'attendances as terlambat' => function($q) use ($startDate, $endDate) {
                    $q->whereNotNull('check_in')
                      ->whereTime('check_in', '>', '08:00')
                      ->whereBetween('created_at', [$startDate, $endDate]);
                }
            ])
            ->orderBy('name');

        $pegawais = $query->paginate(15)->withQueryString();

        // Calculate aggregate statistics
        $totalPegawai = User::where('role', 'pegawai')->count();

        // Total hadir dan terlambat dari semua pegawai
        $totalHadir = 0;
        $totalTerlambat = 0;
        $totalRecordAbsen = 0;

        foreach ($pegawais as $pegawai) {
            $totalHadir += $pegawai->hadir;
            $totalTerlambat += $pegawai->terlambat;
            $totalRecordAbsen += $pegawai->total_absen;
        }

        // ✅ PERBAIKAN #2: Hitung rata-rata persentase kehadiran per pegawai
        $totalPersentase = 0;
        $countWithAbsen = 0;

        foreach ($pegawais as $pegawai) {
            if ($pegawai->total_absen > 0) {
                $persen = round(($pegawai->hadir / $pegawai->total_absen) * 100, 2);
                $totalPersentase += $persen;
                $countWithAbsen++;
            }
        }

        $persentaseHadir = $countWithAbsen > 0 
            ? round($totalPersentase / $countWithAbsen, 2) 
            : 0;

        // ✅ PERBAIKAN #3: Tambahkan info periode
        $namaBulan = Carbon::create()->month($bulan)->locale('id')->isoFormat('MMMM');
        $periode = "$namaBulan $tahun";

        return view('admin.laporan.rekap-pegawai', compact(
            'pegawais', 
            'bulan', 
            'tahun', 
            'totalPegawai', 
            'totalHadir', 
            'totalTerlambat', 
            'persentaseHadir',
            'periode'
        ));
    }

    /**
     * Export rekap pegawai ke Excel
     */
    public function exportRekapPegawai(Request $request)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        $bulan = $request->filled('bulan') ? $request->bulan : now()->month;
        $tahun = $request->filled('tahun') ? $request->tahun : now()->year;

        // ✅ PERBAIKAN: Gunakan date range dengan timezone yang benar
        $startDate = Carbon::create($tahun, $bulan, 1, 0, 0, 0, 'Asia/Jakarta');
        $endDate = $startDate->copy()->endOfMonth();

        $query = User::where('role', 'pegawai')
            ->withCount([
                'attendances as total_absen' => function($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                },
                'attendances as hadir' => function($q) use ($startDate, $endDate) {
                    $q->whereNotNull('check_in')
                      ->whereBetween('created_at', [$startDate, $endDate]);
                },
                'attendances as terlambat' => function($q) use ($startDate, $endDate) {
                    $q->whereNotNull('check_in')
                      ->whereTime('check_in', '>', '08:00')
                      ->whereBetween('created_at', [$startDate, $endDate]);
                }
            ]);

        $pegawais = $query->get();

        $filename = 'rekap_pegawai_' . now()->format('Y-m-d_His') . '.xlsx';

        return response()->streamDownload(function () use ($pegawais) {
            $output = fopen('php://output', 'w');
            
            fputcsv($output, [
                'No',
                'Nama Pegawai',
                'Email',
                'Total Absen',
                'Hadir',
                'Terlambat',
                'Persentase Kehadiran'
            ]);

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
}