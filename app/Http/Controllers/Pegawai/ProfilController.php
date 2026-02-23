<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    /**
     * Display profile dashboard
     */
    public function index()
    {
        $user = auth()->user();
        
        // Statistik absensi
        $attendanceStats = $this->getAttendanceStats($user);
        
        // Aktivitas terakhir
        $recentActivities = $this->getRecentActivities($user);
        
        // Informasi akun
        $accountInfo = $this->getAccountInfo($user);

        return view('pegawai.profil.index', compact(
            'user',
            'attendanceStats',
            'recentActivities',
            'accountInfo'
        ));
    }

    /**
     * Show the form for editing the profile.
     */
    public function edit()
    {
        $user = auth()->user();
        return view('pegawai.profil.edit', compact('user'));
    }

    /**
     * Update the profile information.
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'phone.max' => 'Nomor telepon maksimal 20 karakter',
            'profile_picture.image' => 'File harus berupa gambar',
            'profile_picture.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'profile_picture.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old picture if exists
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            // Store new picture
            $path = $request->file('profile_picture')->store('profile-pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        // Update user data
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? $user->phone,
            'address' => $validated['address'] ?? $user->address,
            'profile_picture' => $validated['profile_picture'] ?? $user->profile_picture,
        ]);

        return redirect()->route('pegawai.profil.index')
            ->with('success', 'Profil berhasil diupdate');
    }

    /**
     * Show password change form
     */
    public function editPassword()
    {
        return view('pegawai.profil.edit-password');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi',
            'password.required' => 'Password baru wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'Password saat ini tidak sesuai'])
                ->withInput();
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password),
            'password_changed_at' => now(),
        ]);

        // Logout from other devices (optional)
        // auth()->logoutOtherDevices($request->password);

        return redirect()->route('pegawai.profil.index')
            ->with('success', 'Password berhasil diubah');
    }

    /**
     * Show account settings
     */
    public function settings()
    {
        $user = auth()->user();
        return view('pegawai.profil.settings', compact('user'));
    }

    /**
     * Update account settings
     */
    public function updateSettings(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'timezone' => 'nullable|string|max:50',
            'language' => 'nullable|string|max:10',
            'notification_email' => 'boolean',
            'notification_absen' => 'boolean',
        ]);

        $user->update([
            'timezone' => $request->timezone ?? $user->timezone,
            'language' => $request->language ?? $user->language,
            'notification_email' => $request->boolean('notification_email'),
            'notification_absen' => $request->boolean('notification_absen'),
        ]);

        return redirect()->route('pegawai.profil.settings')
            ->with('success', 'Pengaturan berhasil disimpan');
    }

    /**
     * Delete profile picture
     */
    public function deleteProfilePicture()
    {
        $user = auth()->user();

        if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        $user->update(['profile_picture' => null]);

        return redirect()->route('pegawai.profil.edit')
            ->with('success', 'Foto profil berhasil dihapus');
    }

    /**
     * Show activity log
     */
    public function activityLog(Request $request)
    {
        $user = auth()->user();

        // Mock activity log (implement with actual logging system)
        $activities = [
            [
                'action' => 'Login',
                'description' => 'Login dari browser Chrome',
                'ip_address' => request()->ip(),
                'created_at' => now()->subHours(2),
            ],
            [
                'action' => 'Absen Masuk',
                'description' => 'Melakukan absen masuk',
                'created_at' => now()->subHours(8),
            ],
            [
                'action' => 'Update Profil',
                'description' => 'Mengupdate informasi profil',
                'created_at' => now()->subDays(1),
            ],
            [
                'action' => 'Absen Keluar',
                'description' => 'Melakukan absen keluar',
                'created_at' => now()->subDays(1)->addHours(9),
            ],
            [
                'action' => 'Change Password',
                'description' => 'Mengubah password akun',
                'created_at' => now()->subDays(3),
            ],
        ];

        return view('pegawai.profil.activity-log', compact('activities'));
    }

    /**
     * Get attendance statistics
     */
    private function getAttendanceStats(User $user)
    {
        $attendances = $user->attendances();

        $totalAbsen = $attendances->count();
        $hadir = $attendances->whereNotNull('check_in')->count();
        $sudahPulang = $attendances->whereNotNull('check_out')->count();
        $terlambat = $attendances->where('is_late', true)->count();

        // Bulan ini
        $bulanIni = $attendances->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Persentase kehadiran
        $percentage = $totalAbsen > 0 ? round(($hadir / $totalAbsen) * 100, 2) : 0;

        return [
            'total_absen' => $totalAbsen,
            'hadir' => $hadir,
            'sudah_pulang' => $sudahPulang,
            'terlambat' => $terlambat,
            'bulan_ini' => $bulanIni,
            'percentage' => $percentage,
        ];
    }

    /**
     * Get recent activities
     */
    private function getRecentActivities(User $user)
    {
        // Mock recent activities
        return [
            [
                'type' => 'absen',
                'action' => 'Absen Masuk',
                'time' => now()->subHours(2),
            ],
            [
                'type' => 'absen',
                'action' => 'Absen Keluar',
                'time' => now()->subHours(10),
            ],
            [
                'type' => 'profile',
                'action' => 'Update Profil',
                'time' => now()->subDays(1),
            ],
        ];
    }

    /**
     * Get account information
     */
    private function getAccountInfo(User $user)
    {
        return [
            'member_since' => $user->created_at->format('d F Y'),
            'last_login' => $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Belum ada',
            'account_status' => $user->is_active ? 'Aktif' : 'Nonaktif',
            'role' => ucfirst($user->role),
        ];
    }

    /**
     * Deactivate account (request)
     */
    public function deactivateAccountForm()
    {
        return view('pegawai.profil.deactivate-account');
    }

    /**
     * Process account deactivation
     */
    public function deactivateAccount(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
            'reason' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            return redirect()->back()
                ->withErrors(['password' => 'Password tidak sesuai'])
                ->withInput();
        }

        // Note: In production, you might want to soft delete or mark as inactive
        // rather than permanently deleting the account
        
        $user->update([
            'is_active' => false,
            'deactivation_reason' => $request->reason,
            'deactivated_at' => now(),
        ]);

        // Logout user
        auth()->logout();

        return redirect()->route('login')
            ->with('success', 'Akun Anda telah dinonaktifkan');
    }

    /**
     * Export personal data
     */
    public function exportData()
    {
        $user = auth()->user();
        $attendances = $user->attendances()->with('user')->get();

        $data = [
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'address' => $user->address,
                'member_since' => $user->created_at->format('Y-m-d H:i:s'),
            ],
            'attendances' => $attendances->map(function($attendance) {
                return [
                    'date' => $attendance->created_at->format('Y-m-d'),
                    'check_in' => $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : null,
                    'check_out' => $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : null,
                    'status' => $attendance->check_out ? 'Sudah Pulang' : ($attendance->check_in ? 'Hadir' : 'Belum Absen'),
                ];
            }),
        ];

        $filename = 'data_pribadi_' . $user->name . '_' . now()->format('Y-m-d_His') . '.json';

        return response()->json($data, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}