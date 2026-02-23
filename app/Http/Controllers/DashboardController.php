<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard based on user role
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Admin Dashboard
        if ($user->isAdmin()) {
            return $this->adminDashboard($user);
        }

        // Pegawai Dashboard
        if ($user->isPegawai()) {
            return $this->pegawaiDashboard($user);
        }

        // Fallback
        return redirect()->route('login');
    }

    /**
     * Admin dashboard data
     */
    private function adminDashboard(User $user)
    {
        // Total pegawai (exclude admin)
        $totalPegawai = User::where('role', 'pegawai')->count();

        // Hadir hari ini (berdasarkan jam_masuk tidak null)
        $hadirHariIni = Attendance::whereDate('created_at', today())
            ->whereNotNull('jam_masuk') // ✅ Ganti check_in → jam_masuk
            ->distinct('user_id')
            ->count('user_id');

        // Total pegawai yang belum absen hari ini
        $pegawaiIds = User::where('role', 'pegawai')->pluck('id');
        $absenHariIniIds = Attendance::whereDate('created_at', today())
            ->whereNotNull('jam_masuk') // ✅ Ganti check_in → jam_masuk
            ->pluck('user_id');

        $belumAbsen = $pegawaiIds->diff($absenHariIniIds)->count();

        // Rekap absen bulan ini (total records)
        $rekapBulanIni = Attendance::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Pegawai terbaru (last 5)
        $pegawaiTerbaru = User::where('role', 'pegawai')
            ->latest()
            ->take(5)
            ->get();

        // ✅ Prepare stats array (untuk view yang mengharapkan $stats)
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'pegawai_count' => $totalPegawai,
            'admin_count' => User::where('role', 'admin')->count(),
        ];

        // Get all users with attendances relationship (untuk tabel daftar pengguna)
        $users = User::with('attendances')->latest()->paginate(10);

        // ✅ Return ke view dashboard.admin dengan semua variabel
        return view('dashboard.admin', compact(
            'stats',
            'users',
            'user',
            'totalPegawai',
            'hadirHariIni',
            'belumAbsen',
            'rekapBulanIni',
            'pegawaiTerbaru'
        ));
    }

    /**
     * Pegawai dashboard data
     */
    private function pegawaiDashboard(User $user)
    {
        // Get today's attendance
        $attendanceHariIni = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->first();

        // Determine status absensi
        $statusAbsensi = 'belum_absen';
        $jamMasuk = '-';
        $jamKeluar = '-';

        if ($attendanceHariIni) {
            // ✅ Ganti check_in → jam_masuk, check_out → jam_keluar
            if ($attendanceHariIni->jam_masuk && $attendanceHariIni->jam_keluar) {
                $statusAbsensi = 'sudah_pulang';
                $jamMasuk = $attendanceHariIni->jam_masuk 
                    ? Carbon::createFromFormat('H:i:s', $attendanceHariIni->jam_masuk)->format('H:i') 
                    : '-';
                $jamKeluar = $attendanceHariIni->jam_keluar 
                    ? Carbon::createFromFormat('H:i:s', $attendanceHariIni->jam_keluar)->format('H:i') 
                    : '-';
            } elseif ($attendanceHariIni->jam_masuk) {
                $statusAbsensi = 'hadir';
                $jamMasuk = $attendanceHariIni->jam_masuk 
                    ? Carbon::createFromFormat('H:i:s', $attendanceHariIni->jam_masuk)->format('H:i') 
                    : '-';
            }
        }

        // Riwayat absensi terakhir (last 5)
        $riwayatAbsensi = Attendance::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Total kehadiran bulan ini (berdasarkan jam_masuk tidak null)
        $totalKehadiran = Attendance::where('user_id', $user->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->whereNotNull('jam_masuk') // ✅ Ganti check_in → jam_masuk
            ->count();

        // Total terlambat bulan ini
        // ⚠️ PERHATIAN: Kolom 'is_late' mungkin belum ada di database Anda!
        // Jika error, comment baris ini atau tambahkan kolom is_late via migrasi
        $totalTerlambat = Attendance::where('user_id', $user->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('is_late', true) // ⚠️ Pastikan kolom 'is_late' ada di tabel
            ->count();

        // Persentase kehadiran bulan ini
        $hariKerja = $this->getWorkingDaysThisMonth();
        $persentaseKehadiran = $hariKerja > 0 
            ? round(($totalKehadiran / $hariKerja) * 100, 0) 
            : 0;

        // ✅ Prepare stats array (untuk view yang mengharapkan $stats)
        $stats = [
            'total' => $totalKehadiran,
            'hadir' => $totalKehadiran,
            'percentage' => $persentaseKehadiran,
        ];

        // Get all attendances for pagination (untuk tabel riwayat absen)
        $attendances = Attendance::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        // ✅ Return ke view dashboard.pegawai dengan semua variabel
        return view('dashboard.pegawai', compact(
            'stats',
            'attendances',
            'user',
            'statusAbsensi',
            'jamMasuk',
            'jamKeluar',
            'riwayatAbsensi',
            'totalKehadiran',
            'totalTerlambat',
            'persentaseKehadiran'
        ));
    }

    /**
     * Calculate working days in current month (exclude weekends)
     */
    private function getWorkingDaysThisMonth(): int
    {
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();
        $days = 0;

        while ($start->lte($end)) {
            // Exclude Saturday (6) and Sunday (0)
            if ($start->dayOfWeek !== Carbon::SATURDAY && $start->dayOfWeek !== Carbon::SUNDAY) {
                $days++;
            }
            $start->addDay();
        }

        return $days;
    }
}