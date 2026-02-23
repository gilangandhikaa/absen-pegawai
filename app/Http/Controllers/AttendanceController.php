<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * ===============================
     * CONSTRUCTOR - MIDDLEWARE
     * ===============================
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * ===============================
     * INDEX - ADMIN DASHBOARD
     * ===============================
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
     * ===============================
     * ABSEN MASUK (PEGAWAI)
     * ===============================
     * 
     * KEBIJAKAN JAM KERJA:
     * - Absen masuk dibuka mulai jam 07:00
     * - Batas akhir absen TEPAT WAKTU: jam 10:00
     * - Absen setelah jam 10:00 dianggap TERLAMBAT
     */
    public function masuk(Request $request)
    {
        $user = auth()->user();

        // Authorization: Hanya pegawai yang bisa absen
        if ($user->role !== 'pegawai') {
            return back()->with('error', 'Hanya pegawai yang dapat melakukan absen');
        }

        // Cek apakah sudah absen masuk hari ini
        $existing = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->first();

        if ($existing && $existing->check_in) {
            return back()->with('error', 'Anda sudah melakukan absen masuk hari ini');
        }

        // Validasi jam kerja
        $currentTime = now()->format('H:i');
        $officeStartTime = '07:00';
        $officeEndTime = '10:00'; // ✅ DIPERBARUI: Batas akhir absen tepat waktu jam 10:00

        // Cek apakah hari libur
        if ($this->isHoliday(today())) {
            return back()->with('error', 'Hari ini adalah hari libur, tidak perlu absen');
        }

        // Cek apakah terlalu pagi (belum jam kerja)
        if ($currentTime < $officeStartTime) {
            return back()->with('error', 'Absen belum dibuka. Jam kerja dimulai pukul 07:00');
        }

        // Tentukan apakah terlambat (absen setelah jam 10:00)
        $isLate = $currentTime > $officeEndTime;

        // Buat atau update absensi
        if ($existing) {
            $existing->update([
                'check_in' => now(),
                'is_late' => $isLate,
            ]);
        } else {
            Attendance::create([
                'user_id' => $user->id,
                'check_in' => now(),
                'is_late' => $isLate,
            ]);
        }

        $message = 'Absen masuk berhasil';
        if ($isLate) {
            $message .= ' (Terlambat)';
        }

        return back()->with('success', $message);
    }

    /**
     * ===============================
     * ABSEN KELUAR (PEGAWAI)
     * ===============================
     * 
     * KEBIJAKAN JAM PULANG:
     * - Absen keluar hanya bisa dilakukan mulai jam 16:00 (4 sore)
     * - Durasi kerja minimal tetap 4 jam sejak absen masuk
     * - Contoh: 
     *   • Masuk jam 07:00 → Bisa pulang jam 16:00+ (sudah 9 jam)
     *   • Masuk jam 13:00 → Bisa pulang jam 17:00+ (minimal 4 jam + jam >= 16:00)
     */
    public function keluar(Request $request)
    {
        $user = auth()->user();

        // Authorization: Hanya pegawai yang bisa absen
        if ($user->role !== 'pegawai') {
            return back()->with('error', 'Hanya pegawai yang dapat melakukan absen');
        }

        // Cari absensi hari ini
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->first();

        // Validasi
        if (!$attendance) {
            return back()->with('error', 'Anda belum melakukan absen masuk hari ini');
        }

        if ($attendance->check_out) {
            return back()->with('error', 'Anda sudah melakukan absen keluar');
        }

        // ✅ VALIDASI BARU: Absen keluar hanya bisa dilakukan mulai jam 16:00
        $currentTime = now()->format('H:i');
        if ($currentTime < '16:00') {
            return back()->with('error', 'Absen keluar baru dapat dilakukan mulai pukul 16:00');
        }

        // Validasi durasi kerja minimal (minimal 4 jam sejak absen masuk)
        $checkInTime = Carbon::parse($attendance->check_in);
        $workDuration = $checkInTime->diffInHours(now());

        if ($workDuration < 4) {
            return back()->with('error', 'Durasi kerja minimal 4 jam sebelum absen keluar');
        }

        // Update waktu absen keluar
        $attendance->update([
            'check_out' => now(),
        ]);

        // Hitung durasi kerja
        $duration = $checkInTime->diffInMinutes(now());
        $hours = floor($duration / 60);
        $minutes = $duration % 60;

        return back()->with('success', "Absen keluar berhasil. Durasi kerja: {$hours} jam {$minutes} menit");
    }

    /**
     * ===============================
     * SHOW DETAIL (ADMIN)
     * ===============================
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
     * ===============================
     * EDIT (ADMIN)
     * ===============================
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
     * ===============================
     * UPDATE (ADMIN)
     * ===============================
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
            $data['check_in'] = Carbon::parse($attendance->created_at->format('Y-m-d') . ' ' . $request->check_in);
        }

        if ($request->filled('check_out')) {
            $data['check_out'] = Carbon::parse($attendance->created_at->format('Y-m-d') . ' ' . $request->check_out);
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
     * ===============================
     * HAPUS (ADMIN)
     * ===============================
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
     * ===============================
     * EXPORT EXCEL (ADMIN)
     * ===============================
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

        $filename = 'data_absensi_' . now()->format('Y-m-d_His') . '.xlsx';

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
     * ===============================
     * EXPORT PDF (ADMIN)
     * ===============================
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

        $pdf = \PDF::loadView('admin.absensi.pdf', compact('attendances', 'stats'))
            ->setPaper('a4', 'landscape');

        $filename = 'data_absensi_' . now()->format('Y-m-d_His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * ===============================
     * GET STATISTICS (PRIVATE)
     * ===============================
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

    /**
     * ===============================
     * CEK HARI LIBUR (PRIVATE)
     * ===============================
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
        ];

        return in_array($date->format('Y-m-d'), $holidays);
    }

    /**
     * ===============================
     * REKAP PER PEGAWAI (ADMIN)
     * ===============================
     */
    public function rekapPegawai(Request $request)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        $query = User::where('role', 'pegawai')->withCount([
            'attendances as total_absen',
            'attendances as hadir' => function($q) {
                $q->whereNotNull('check_in');
            },
            'attendances as terlambat' => function($q) {
                $q->where('is_late', true);
            },
            'attendances as sudah_pulang' => function($q) {
                $q->whereNotNull('check_out');
            }
        ]);

        // Filter berdasarkan rentang tanggal
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->withCount([
                'attendances as total_absen' => function($q) use ($request) {
                    $q->whereBetween('created_at', [$request->date_from, $request->date_to]);
                },
                'attendances as hadir' => function($q) use ($request) {
                    $q->whereBetween('created_at', [$request->date_from, $request->date_to])
                      ->whereNotNull('check_in');
                },
                'attendances as terlambat' => function($q) use ($request) {
                    $q->whereBetween('created_at', [$request->date_from, $request->date_to])
                      ->where('is_late', true);
                },
                'attendances as sudah_pulang' => function($q) use ($request) {
                    $q->whereBetween('created_at', [$request->date_from, $request->date_to])
                      ->whereNotNull('check_out');
                }
            ]);
        }

        $pegawais = $query->orderBy('name')->get();

        return view('admin.absensi.rekap-pegawai', compact('pegawais', 'request'));
    }

    /**
     * ===============================
     * EXPORT REKAP PEGAWAI (ADMIN)
     * ===============================
     */
    public function exportRekapPegawai(Request $request)
    {
        // Authorization
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan');
        }

        $query = User::where('role', 'pegawai')->withCount([
            'attendances as total_absen',
            'attendances as hadir' => function($q) use ($request) {
                if ($request->filled('date_from') && $request->filled('date_to')) {
                    $q->whereBetween('created_at', [$request->date_from, $request->date_to]);
                }
                $q->whereNotNull('check_in');
            },
            'attendances as terlambat' => function($q) use ($request) {
                if ($request->filled('date_from') && $request->filled('date_to')) {
                    $q->whereBetween('created_at', [$request->date_from, $request->date_to]);
                }
                $q->where('is_late', true);
            }
        ]);

        $pegawais = $query->get();

        $filename = 'rekap_absensi_pegawai_' . now()->format('Y-m-d_His') . '.xlsx';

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
}