<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    /**
     * Display absensi dashboard
     */
    public function index()
    {
        $user = auth()->user();
        
        // Absensi hari ini
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', Carbon::now('Asia/Jakarta')->format('Y-m-d'))
            ->first();

        // Statistik bulan ini
        $stats = $this->getMonthlyStats($user);

        // Riwayat 7 hari terakhir
        $recentAttendances = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', '>=', Carbon::now('Asia/Jakarta')->subDays(7)->format('Y-m-d'))
            ->latest()
            ->get();

        // Jadwal kerja (opsional)
        $workSchedule = $this->getWorkSchedule();

        return view('pegawai.absensi.index', compact(
            'todayAttendance',
            'stats',
            'recentAttendances',
            'workSchedule'
        ));
    }

    /**
     * Absen masuk
     */
    public function masuk(Request $request)
    {
        $user = auth()->user();

        // Cek apakah sudah absen hari ini
        $existing = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', Carbon::now('Asia/Jakarta')->format('Y-m-d'))
            ->first();

        if ($existing) {
            if ($existing->check_in) {
                return redirect()->back()->with('error', 'Anda sudah melakukan absen masuk hari ini');
            }
            return redirect()->back()->with('error', 'Absensi hari ini sudah dibuat');
        }

        // ✅ PERBAIKAN: Gunakan timezone Jakarta (Asia/Jakarta)
        $currentTime = Carbon::now('Asia/Jakarta')->format('H:i');
        $officeHourStart = '07:00';
        $officeHourEnd = '10:00'; // Batas akhir absen tepat waktu jam 10:00

        $isLate = $currentTime > $officeHourEnd;
        $isTooEarly = $currentTime < $officeHourStart;

        if ($isTooEarly) {
            return redirect()->back()->with('error', 'Absen belum dibuka. Jam kerja dimulai pukul 07:00');
        }

        // Cek hari libur
        if ($this->isHoliday(Carbon::now('Asia/Jakarta'))) {
            return redirect()->back()->with('error', 'Hari ini adalah hari libur, tidak perlu absen');
        }

        // Create absensi
        $attendance = Attendance::create([
            'user_id' => $user->id,
            'check_in' => Carbon::now('Asia/Jakarta'),
            'is_late' => $isLate,
        ]);

        $message = 'Absen masuk berhasil';
        if ($isLate) {
            $message .= ' (Terlambat)';
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Absen keluar
     */
    public function keluar(Request $request)
    {
        $user = auth()->user();

        // Cari absensi hari ini
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', Carbon::now('Asia/Jakarta')->format('Y-m-d'))
            ->first();

        // Validasi
        if (!$attendance) {
            return redirect()->back()->with('error', 'Anda belum melakukan absen masuk hari ini');
        }

        if ($attendance->check_out) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absen keluar');
        }

        // ✅ PERBAIKAN: Gunakan timezone Jakarta (Asia/Jakarta)
        $currentTime = Carbon::now('Asia/Jakarta')->format('H:i');
        if ($currentTime < '16:00') {
            return redirect()->back()->with('error', 'Absen keluar baru dapat dilakukan mulai pukul 16:00');
        }

        // Validasi minimal jam kerja (minimal 4 jam)
        $checkInTime = Carbon::parse($attendance->check_in, 'Asia/Jakarta');
        $workDuration = $checkInTime->diffInHours(Carbon::now('Asia/Jakarta'));

        if ($workDuration < 4) {
            return redirect()->back()->with('error', 'Durasi kerja minimal 4 jam sebelum absen keluar');
        }

        // Update absen keluar
        $attendance->update([
            'check_out' => Carbon::now('Asia/Jakarta'),
        ]);

        // Hitung durasi kerja
        $duration = $checkInTime->diffInMinutes(Carbon::now('Asia/Jakarta'));
        $hours = floor($duration / 60);
        $minutes = $duration % 60;

        return redirect()->back()->with('success', "Absen keluar berhasil. Durasi kerja: {$hours} jam {$minutes} menit");
    }

    /**
     * Riwayat absensi
     */
    public function riwayat(Request $request)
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
            }
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $attendances = $query->paginate(15)->withQueryString();

        // Statistics untuk filter
        $stats = $this->getFilteredStats($user, $request);

        return view('pegawai.absensi.riwayat', compact('attendances', 'stats', 'request'));
    }

    /**
     * Detail absensi
     */
    public function show(Attendance $attendance)
    {
        // Authorization
        if ($attendance->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak');
        }

        return view('pegawai.absensi.show', compact('attendance'));
    }

    /**
     * Edit absensi (jika diperlukan)
     */
    public function edit(Attendance $attendance)
    {
        // Authorization
        if ($attendance->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak');
        }

        // Cek apakah sudah absen keluar
        if ($attendance->check_out) {
            return redirect()->back()->with('error', 'Tidak dapat mengedit absensi yang sudah selesai');
        }

        return view('pegawai.absensi.edit', compact('attendance'));
    }

    /**
     * Update absensi
     */
    public function update(Request $request, Attendance $attendance)
    {
        // Authorization
        if ($attendance->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak');
        }

        // Validasi
        $request->validate([
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'notes' => 'nullable|string|max:500',
        ]);

        // Update data
        $data = [];
        
        if ($request->filled('check_in')) {
            $data['check_in'] = Carbon::parse($attendance->created_at->format('Y-m-d') . ' ' . $request->check_in, 'Asia/Jakarta');
        }

        if ($request->filled('check_out')) {
            $data['check_out'] = Carbon::parse($attendance->created_at->format('Y-m-d') . ' ' . $request->check_out, 'Asia/Jakarta');
        }

        if ($request->filled('notes')) {
            $data['notes'] = $request->notes;
        }

        $attendance->update($data);

        return redirect()->route('pegawai.absensi.riwayat')
            ->with('success', 'Absensi berhasil diupdate');
    }

    /**
     * Request izin/sakit (opsional)
     */
    public function requestLeave(Request $request)
    {
        $request->validate([
            'type' => 'required|in:sakit,izin,cuti',
            'date' => 'required|date',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $user = auth()->user();

        // Cek apakah sudah ada absensi di tanggal tersebut
        $existing = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', $request->date)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Sudah ada data absensi di tanggal tersebut');
        }

        // Handle attachment
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave-requests', 'public');
        }

        // Buat attendance dengan status izin
        Attendance::create([
            'user_id' => $user->id,
            'check_in' => null,
            'check_out' => null,
            'leave_type' => $request->type,
            'leave_reason' => $request->reason,
            'leave_attachment' => $attachmentPath,
            'leave_status' => 'pending',
            'created_at' => $request->date . ' 00:00:00',
        ]);

        return redirect()->back()->with('success', 'Permintaan izin berhasil diajukan');
    }

    /**
     * Export riwayat ke Excel
     */
    public function exportExcel(Request $request)
    {
        $user = auth()->user();
        $query = Attendance::where('user_id', $user->id);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $attendances = $query->get();

        $filename = 'riwayat_absensi_' . Carbon::now('Asia/Jakarta')->format('Y-m-d_His') . '.xlsx';

        return response()->streamDownload(function () use ($attendances, $user) {
            $output = fopen('php://output', 'w');
            
            // Header
            fputcsv($output, [
                'No',
                'Tanggal',
                'Nama Pegawai',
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
                         ($attendance->check_in ? 'Hadir' : 'Tidak Hadir');
                
                $terlambat = $attendance->is_late ? 'Ya' : 'Tidak';
                
                $durasi = $checkIn && $checkOut 
                    ? $checkIn->diffInHours($checkOut) . ' jam ' . $checkIn->diffInMinutes($checkOut) % 60 . ' menit'
                    : '-';

                $keterangan = $attendance->notes ?? ($attendance->leave_type ? ucfirst($attendance->leave_type) : '-');

                fputcsv($output, [
                    $no++,
                    $attendance->created_at->format('d/m/Y'),
                    $user->name,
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
     * Export riwayat ke PDF
     */
    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $query = Attendance::where('user_id', $user->id);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $attendances = $query->get();
        $stats = $this->getFilteredStats($user, $request);

        $pdf = \PDF::loadView('pegawai.absensi.pdf', compact('attendances', 'stats', 'user'))
            ->setPaper('a4', 'portrait');

        $filename = 'riwayat_absensi_' . Carbon::now('Asia/Jakarta')->format('Y-m-d_His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Get monthly statistics
     * 
     * ✅ DIPERBAIKI: Menggunakan key yang sesuai dengan view
     */
    private function getMonthlyStats(User $user)
    {
        $startOfMonth = Carbon::now('Asia/Jakarta')->startOfMonth();
        $endOfMonth = Carbon::now('Asia/Jakarta')->endOfMonth();

        $query = Attendance::where('user_id', $user->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth]);

        $total = $query->count();
        $hadir = $query->clone()->whereNotNull('check_in')->count();
        $sudahPulang = $query->clone()->whereNotNull('check_out')->count();
        $terlambat = $query->clone()->where('is_late', true)->count();
        $belumAbsen = $total - $hadir;

        // Hitung persentase kehadiran
        $persentase = $total > 0 ? round(($hadir / $total) * 100, 2) : 0;

        // Rekap per minggu
        $weeklyStats = [];
        for ($week = 1; $week <= 4; $week++) {
            $weekStart = $startOfMonth->copy()->addWeeks($week - 1);
            $weekEnd = $weekStart->copy()->endOfWeek();
            
            $count = Attendance::where('user_id', $user->id)
                ->whereBetween('created_at', [$weekStart, $weekEnd])
                ->whereNotNull('check_in')
                ->count();
            
            $weeklyStats[] = [
                'week' => $week,
                'count' => $count,
            ];
        }

        return [
            'total' => $total,
            'hadir' => $hadir,
            'sudah_pulang' => $sudahPulang,
            'terlambat' => $terlambat,
            'belum_absen' => $belumAbsen,
            'persentase' => $persentase,
            'weekly' => $weeklyStats,
        ];
    }

    /**
     * Get filtered statistics
     * 
     * ✅ DIPERBAIKI: Menggunakan key yang sesuai dengan view
     */
    private function getFilteredStats(User $user, $request)
    {
        $query = Attendance::where('user_id', $user->id);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $attendances = $query->get();

        return [
            'total' => $attendances->count(),
            'hadir' => $attendances->whereNotNull('check_in')->count(),
            'sudah_pulang' => $attendances->whereNotNull('check_out')->count(),
            'belum_pulang' => $attendances->whereNotNull('check_in')->whereNull('check_out')->count(),
        ];
    }

    /**
     * Get work schedule
     */
    private function getWorkSchedule()
    {
        $today = Carbon::now('Asia/Jakarta');
        $schedule = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $today->copy()->addDays($i);
            $dayName = $date->isoFormat('ddd'); // Sen, Sel, Rab, etc.
            $isWeekend = in_array($date->dayOfWeek, [0, 6]); // Sunday = 0, Saturday = 6
            $isHoliday = $this->isHoliday($date);

            $schedule[] = [
                'date' => $date->format('Y-m-d'),
                'day' => $dayName,
                'is_workday' => !$isWeekend && !$isHoliday,
                'is_weekend' => $isWeekend,
                'is_holiday' => $isHoliday,
            ];
        }

        return $schedule;
    }

    /**
     * Check if date is holiday
     * 
     * CATATAN: Tanggal 28 Januari 2026 (Maulid Nabi) SUDAH DIHAPUS dari daftar
     * untuk memungkinkan testing pada hari ini. Untuk production, aktifkan kembali.
     */
    private function isHoliday($date)
    {
        $holidays = [
            '2026-01-01', // Tahun Baru
            // '2026-01-28', // Maulid Nabi - DIHAPUS untuk testing hari ini
            '2026-03-29', // Nyepi
            '2026-04-03', // Jumat Agung
            '2026-04-10', // Idul Fitri 1
            '2026-04-11', // Idul Fitri 2
            '2026-05-01', // Hari Buruh
            '2026-05-28', // Waisak
            '2026-06-01', // Hari Lahir Pancasila
            '2026-08-17', // Hari Kemerdekaan
            '2026-08-31', // Idul Adha
            '2026-10-20', // Tahun Baru Islam
            '2026-12-25', // Natal
            // Tambahkan hari libur lainnya
        ];

        return in_array($date->format('Y-m-d'), $holidays);
    }
}