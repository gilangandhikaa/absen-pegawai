<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Query dasar
        $query = Attendance::where('user_id', $user->id);

        // Filter tanggal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter status
        if ($request->filled('status')) {
            if ($request->status === 'hadir') {
                $query->whereNotNull('check_in');
            } elseif ($request->status === 'sudah_pulang') {
                $query->whereNotNull('check_out');
            } elseif ($request->status === 'belum_pulang') {
                $query->whereNotNull('check_in')->whereNull('check_out');
            } elseif ($request->status === 'belum_absen') {
                $query->whereNull('check_in');
            }
        }

        // Filter terlambat
        if ($request->filled('terlambat')) {
            $query->where('is_late', $request->terlambat === 'ya');
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        // Validasi sort column
        $allowedSorts = ['created_at', 'check_in', 'check_out'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Pagination
        $attendances = $query->paginate(15)->withQueryString();

        // Statistics
        $stats = $this->getStatistics($user, $request);

        // Summary untuk periode
        $summary = $this->getSummary($user, $request);

        return view('pegawai.laporan.index', compact('attendances', 'stats', 'summary', 'request'));
    }

    /**
     * Show detail laporan
     */
    public function show(Attendance $attendance)
    {
        // Authorization
        if ($attendance->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak');
        }

        return view('pegawai.laporan.show', compact('attendance'));
    }

    /**
     * Cetak laporan (preview)
     */
    public function cetak(Request $request)
    {
        $user = auth()->user();

        $query = Attendance::where('user_id', $user->id);

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $attendances = $query->latest()->get();
        $stats = $this->getStatistics($user, $request);
        $summary = $this->getSummary($user, $request);

        return view('pegawai.laporan.cetak', compact('attendances', 'stats', 'summary', 'request'));
    }

    /**
     * Export laporan ke Excel
     */
    public function exportExcel(Request $request)
    {
        $user = auth()->user();

        $query = Attendance::where('user_id', $user->id);

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            if ($request->status === 'hadir') {
                $query->whereNotNull('check_in');
            } elseif ($request->status === 'sudah_pulang') {
                $query->whereNotNull('check_out');
            }
        }

        $attendances = $query->latest()->get();
        $stats = $this->getStatistics($user, $request);

        $filename = 'laporan_absensi_' . now()->format('Y-m-d_His') . '.xlsx';

        return response()->streamDownload(function () use ($attendances, $user, $stats) {
            $output = fopen('php://output', 'w');
            
            // Header company info
            fputcsv($output, ['SISTEM ABSENSI KARYAWAN']);
            fputcsv($output, ['DATA LAPORAN ABSENSI']);
            fputcsv($output, []);
            fputcsv($output, ['Nama Pegawai', $user->name]);
            fputcsv($output, ['Email', $user->email]);
            fputcsv($output, ['Periode', request('date_from', 'Semua') . ' s/d ' . request('date_to', 'Semua')]);
            fputcsv($output, []);
            
            // Statistics
            fputcsv($output, ['STATISTIK ABSENSI']);
            fputcsv($output, ['Total Absen', $stats['total']]);
            fputcsv($output, ['Total Hadir', $stats['hadir']]);
            fputcsv($output, ['Sudah Pulang', $stats['sudah_pulang']]);
            fputcsv($output, ['Terlambat', $stats['terlambat']]);
            fputcsv($output, ['Persentase Kehadiran', $stats['persentase'] . '%']);
            fputcsv($output, []);
            
            // Header table
            fputcsv($output, [
                'No',
                'Tanggal',
                'Hari',
                'Jam Masuk',
                'Jam Keluar',
                'Durasi Kerja',
                'Status',
                'Terlambat',
                'Keterangan'
            ]);

            // Data
            $no = 1;
            foreach ($attendances as $attendance) {
                $checkIn = $attendance->check_in ? Carbon::parse($attendance->check_in) : null;
                $checkOut = $attendance->check_out ? Carbon::parse($attendance->check_out) : null;
                
                $status = $attendance->check_out ? 'Sudah Pulang' : 
                         ($attendance->check_in ? 'Hadir' : 'Belum Absen');
                
                $terlambat = $attendance->is_late ? 'Ya' : 'Tidak';
                
                $durasi = '-';
                if ($checkIn && $checkOut) {
                    $hours = $checkIn->diffInHours($checkOut);
                    $minutes = $checkIn->diffInMinutes($checkOut) % 60;
                    $durasi = "{$hours} jam {$minutes} menit";
                }

                $keterangan = $attendance->notes ?? ($attendance->leave_type ? ucfirst($attendance->leave_type) : '-');

                fputcsv($output, [
                    $no++,
                    $attendance->created_at->format('d/m/Y'),
                    $attendance->created_at->isoFormat('dddd'),
                    $checkIn ? $checkIn->format('H:i') : '-',
                    $checkOut ? $checkOut->format('H:i') : '-',
                    $durasi,
                    $status,
                    $terlambat,
                    $keterangan,
                ]);
            }

            // Footer summary
            fputcsv($output, []);
            fputcsv($output, ['Total Data', count($attendances)]);
            fputcsv($output, ['Dicetak pada', now()->format('d/m/Y H:i:s')]);
            fputcsv($output, ['Oleh', $user->name]);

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
        $user = auth()->user();

        $query = Attendance::where('user_id', $user->id);

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $attendances = $query->latest()->get();
        $stats = $this->getStatistics($user, $request);
        $summary = $this->getSummary($user, $request);

        // Generate PDF
        $pdf = \PDF::loadView('pegawai.laporan.pdf', compact('attendances', 'stats', 'summary', 'user', 'request'))
            ->setPaper('a4', 'landscape')
            ->setOption('margin-top', 10)
            ->setOption('margin-bottom', 10)
            ->setOption('margin-left', 10)
            ->setOption('margin-right', 10);

        $filename = 'laporan_absensi_' . now()->format('Y-m-d_His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Get statistics
     */
    private function getStatistics(User $user, $request)
    {
        $query = Attendance::where('user_id', $user->id);

        // Apply same filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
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

    /**
     * Get summary for period
     */
    private function getSummary(User $user, $request)
    {
        $query = Attendance::where('user_id', $user->id);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $attendances = $query->get();

        // Total durasi kerja
        $totalMinutes = 0;
        foreach ($attendances as $attendance) {
            if ($attendance->check_in && $attendance->check_out) {
                $checkIn = Carbon::parse($attendance->check_in);
                $checkOut = Carbon::parse($attendance->check_out);
                $totalMinutes += $checkIn->diffInMinutes($checkOut);
            }
        }

        $totalHours = floor($totalMinutes / 60);
        $totalRemainingMinutes = $totalMinutes % 60;

        // Rata-rata durasi per hari
        $completedDays = $attendances->whereNotNull('check_out')->count();
        $avgMinutes = $completedDays > 0 ? floor($totalMinutes / $completedDays) : 0;
        $avgHours = floor($avgMinutes / 60);
        $avgRemainingMinutes = $avgMinutes % 60;

        // Rekap per hari dalam seminggu
        $dayStats = [];
        $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        for ($day = 0; $day < 7; $day++) {
            $count = $attendances->filter(function($attendance) use ($day) {
                return $attendance->created_at->dayOfWeek === $day && $attendance->check_in;
            })->count();
            
            $dayStats[$dayNames[$day]] = $count;
        }

        // Rekap per jam masuk
        $hourStats = [];
        for ($hour = 6; $hour <= 12; $hour++) {
            $count = $attendances->filter(function($attendance) use ($hour) {
                return $attendance->check_in && Carbon::parse($attendance->check_in)->hour === $hour;
            })->count();
            
            if ($count > 0) {
                $hourStats[$hour] = $count;
            }
        }

        return [
            'total_durasi' => [
                'hours' => $totalHours,
                'minutes' => $totalRemainingMinutes,
                'raw_minutes' => $totalMinutes,
            ],
            'rata_rata' => [
                'hours' => $avgHours,
                'minutes' => $avgRemainingMinutes,
            ],
            'hari_stats' => $dayStats,
            'jam_masuk_stats' => $hourStats,
            'total_hari' => $attendances->count(),
            'total_hadir' => $attendances->whereNotNull('check_in')->count(),
        ];
    }

    /**
     * Rekap bulanan
     */
    public function rekapBulanan(Request $request)
    {
        $user = auth()->user();
        
        $bulan = $request->filled('bulan') ? $request->bulan : now()->month;
        $tahun = $request->filled('tahun') ? $request->tahun : now()->year;

        // Data per tanggal dalam bulan
        $daysInMonth = Carbon::create($tahun, $bulan, 1)->daysInMonth;
        $rekap = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::create($tahun, $bulan, $day);
            $dayName = $date->isoFormat('dddd');
            
            $attendance = Attendance::where('user_id', $user->id)
                ->whereDate('created_at', $date->format('Y-m-d'))
                ->first();

            $rekap[] = [
                'tanggal' => $date->format('Y-m-d'),
                'hari' => $dayName,
                'absen' => $attendance,
                'status' => $this->getStatusLabel($attendance),
            ];
        }

        // Statistics bulan ini
        $stats = Attendance::where('user_id', $user->id)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->get();

        $totalHadir = $stats->whereNotNull('check_in')->count();
        $totalPulang = $stats->whereNotNull('check_out')->count();
        $totalTerlambat = $stats->where('is_late', true)->count();

        return view('pegawai.laporan.rekap-bulanan', compact('rekap', 'bulan', 'tahun', 'totalHadir', 'totalPulang', 'totalTerlambat'));
    }

    /**
     * Get status label
     */
    private function getStatusLabel($attendance)
    {
        if (!$attendance) {
            return 'Tidak Hadir';
        }
        
        if ($attendance->leave_type) {
            return ucfirst($attendance->leave_type);
        }
        
        if ($attendance->check_out) {
            return 'Sudah Pulang';
        }
        
        if ($attendance->check_in) {
            return 'Hadir';
        }
        
        return 'Belum Absen';
    }
}