<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Query dasar
        $query = User::where('role', 'pegawai');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $pegawais = $query->paginate(15)->withQueryString();

        // Statistics
        $stats = [
            'total' => User::where('role', 'pegawai')->count(),
            'active' => User::where('role', 'pegawai')->where('is_active', true)->count(),
            'inactive' => User::where('role', 'pegawai')->where('is_active', false)->count(),
        ];

        return view('admin.pegawai.index', compact('pegawais', 'stats', 'request'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pegawai.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.unique' => 'Email sudah terdaftar',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Generate password otomatis jika tidak diisi
        $password = $request->password ?? $this->generateRandomPassword(8);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($password),
            'role' => 'pegawai',
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
            'password_generated' => !$request->filled('password'), // Flag untuk password auto-generated
        ]);

        // Flash password ke session untuk ditampilkan di view (sekali saja)
        if (!$request->filled('password')) {
            session(['generated_password' => $password]);
        }

        return redirect()->route('admin.pegawai.index')
            ->with('success', 'Pegawai berhasil ditambahkan')
            ->with('show_password', !$request->filled('password'));
    }

    /**
     * Display the specified resource.
     */
    public function show(User $pegawai)
    {
        $this->authorizeUser($pegawai);
        
        // Statistik absensi pegawai
        $attendanceStats = $this->getAttendanceStats($pegawai);

        return view('admin.pegawai.show', compact('pegawai', 'attendanceStats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $pegawai)
    {
        $this->authorizeUser($pegawai);
        
        return view('admin.pegawai.edit', compact('pegawai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $pegawai)
    {
        $this->authorizeUser($pegawai);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $pegawai->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $pegawai->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('admin.pegawai.index')
            ->with('success', 'Data pegawai berhasil diupdate');
    }

    /**
     * Reset password pegawai
     */
    public function resetPassword(Request $request, User $pegawai)
    {
        $this->authorizeUser($pegawai);
        
        $request->validate([
            'password' => 'nullable|min:8|confirmed',
        ]);

        if ($request->filled('password')) {
            // Reset dengan password custom
            $password = $request->password;
            $message = 'Password berhasil direset';
        } else {
            // Reset dengan password auto-generated
            $password = $this->generateRandomPassword(8);
            $message = 'Password berhasil direset ke password otomatis';
        }

        $pegawai->update([
            'password' => Hash::make($password),
            'password_generated' => !$request->filled('password'),
        ]);

        // Flash password untuk ditampilkan
        session(['reset_password' => $password]);

        return redirect()->route('admin.pegawai.show', $pegawai)
            ->with('success', $message)
            ->with('show_password', true);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $pegawai)
    {
        $this->authorizeUser($pegawai);
        
        // Cek apakah pegawai memiliki data absensi
        $hasAttendance = $pegawai->attendances()->exists();

        // Jika memiliki data absensi, tampilkan warning dan minta konfirmasi hapus paksa
        if ($hasAttendance) {
            return redirect()->route('admin.pegawai.index')
                ->with('warning', 'Pegawai ini memiliki data absensi. Apakah Anda yakin ingin menghapus?')
                ->with('pegawai_id', $pegawai->id);
        }

        // Jika tidak ada data absensi, hapus langsung
        $pegawai->delete();

        return redirect()->route('admin.pegawai.index')
            ->with('success', 'Pegawai berhasil dihapus');
    }

    /**
     * Force delete with attendance data
     */
    public function forceDelete(User $pegawai)
    {
        $this->authorizeUser($pegawai);

        // Delete attendance data first
        $pegawai->attendances()->delete();
        
        // Delete pegawai
        $pegawai->delete();

        return redirect()->route('admin.pegawai.index')
            ->with('success', 'Pegawai dan data absensi berhasil dihapus');
    }

    /**
     * Export data pegawai ke Excel (CSV - 100% Kompatibel)
     */
    public function exportExcel()
    {
        $pegawais = User::where('role', 'pegawai')->get();
        $user = auth()->user();
        $filename = 'data_pegawai_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($pegawais, $user) {
            // UTF-8 BOM untuk Excel Windows
            echo "\xEF\xBB\xBF";
            
            $output = fopen('php://output', 'w');
            
            // Header informasi
            fputcsv($output, ['DATA PEGAWAI'], ';');
            fputcsv($output, ['PT. Contoh Perusahaan'], ';');
            fputcsv($output, ['Tanggal Export: ' . now()->format('d/m/Y H:i:s')], ';');
            fputcsv($output, ['Dicetak Oleh: ' . $user->name . ' (' . $user->role . ')'], ';');
            fputcsv($output, [], ';'); // Baris kosong
            
            // Header tabel
            fputcsv($output, [
                'No',
                'Nama',
                'Email',
                'Telepon',
                'Alamat',
                'Status',
                'Tanggal Daftar',
                'Terakhir Update'
            ], ';');

            // Data
            $no = 1;
            foreach ($pegawais as $pegawai) {
                fputcsv($output, [
                    $no++,
                    $pegawai->name,
                    $pegawai->email,
                    $pegawai->phone ?? '-',
                    $pegawai->address ?? '-',
                    $pegawai->is_active ? 'Aktif' : 'Nonaktif',
                    $pegawai->created_at->format('d/m/Y H:i'),
                    $pegawai->updated_at->format('d/m/Y H:i'),
                ], ';');
            }
            
            // Footer statistik
            fputcsv($output, [], ';'); // Baris kosong
            fputcsv($output, ['TOTAL PEGAWAI: ' . $pegawais->count()], ';');
            fputcsv($output, ['PEGAWAI AKTIF: ' . $pegawais->where('is_active', true)->count()], ';');
            fputcsv($output, ['PEGAWAI NONAKTIF: ' . $pegawais->where('is_active', false)->count()], ';');

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Export data pegawai ke PDF
     */
    public function exportPdf()
    {
        $pegawais = User::where('role', 'pegawai')->get();
        $user = auth()->user();

        $pdf = Pdf::loadView('admin.pegawai.pdf', compact('pegawais', 'user'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('data_pegawai_' . now()->format('Y-m-d_His') . '.pdf');
    }

    /**
     * Bulk delete pegawai
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:users,id',
        ]);

        $deleted = 0;
        $withAttendance = 0;

        foreach ($request->ids as $id) {
            $pegawai = User::where('role', 'pegawai')->findOrFail($id);
            
            if ($pegawai->attendances()->exists()) {
                $withAttendance++;
                continue; // Skip jika ada data absensi
            }

            $pegawai->delete();
            $deleted++;
        }

        $message = "Berhasil menghapus {$deleted} pegawai";
        if ($withAttendance > 0) {
            $message .= ". {$withAttendance} pegawai tidak dihapus karena memiliki data absensi.";
        }

        return redirect()->route('admin.pegawai.index')
            ->with('success', $message);
    }

    /**
     * Toggle active status
     */
    public function toggleActive(User $pegawai)
    {
        $this->authorizeUser($pegawai);
        
        $pegawai->update([
            'is_active' => !$pegawai->is_active,
        ]);

        $status = $pegawai->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->back()
            ->with('success', "Pegawai berhasil {$status}");
    }

    /**
     * Generate random password
     */
    private function generateRandomPassword($length = 8)
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $password = '';
        $max = strlen($characters) - 1;
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[random_int(0, $max)];
        }
        
        return $password;
    }

    /**
     * Get attendance statistics for a pegawai
     */
    private function getAttendanceStats(User $pegawai)
    {
        $attendances = $pegawai->attendances();

        $totalAbsen = $attendances->count();
        $hadir = $attendances->whereNotNull('check_in')->count();
        $sudahPulang = $attendances->whereNotNull('check_out')->count();
        $terlambat = $attendances->whereNotNull('check_in')
            ->whereTime('check_in', '>', '08:00')
            ->count();

        // Kehadiran bulan ini
        $bulanIni = $attendances->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Rekap 7 hari terakhir
        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = $attendances->whereDate('created_at', $date->format('Y-m-d'))->count();
            
            $last7Days[] = [
                'date' => $date->format('d/m'),
                'day' => $date->isoFormat('ddd'),
                'count' => $count,
            ];
        }

        return [
            'total_absen' => $totalAbsen,
            'hadir' => $hadir,
            'sudah_pulang' => $sudahPulang,
            'terlambat' => $terlambat,
            'bulan_ini' => $bulanIni,
            'last_7_days' => $last7Days,
        ];
    }

    /**
     * Authorize user is pegawai
     */
    private function authorizeUser(User $user)
    {
        if ($user->role !== 'pegawai') {
            abort(403, 'Akses ditolak. User bukan pegawai.');
        }
    }
}