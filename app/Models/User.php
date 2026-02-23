<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // admin | pegawai
        
        // Additional profile fields
        'phone',
        'address',
        'profile_picture',
        
        // Preferences
        'timezone',
        'language',
        
        // Notifications
        'notification_email',
        'notification_absen',
        
        // Status
        'is_active',
        
        // Tracking
        'password_changed_at',
        'last_login_at',
        'deactivation_reason',
        'deactivated_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password_changed_at' => 'datetime',
        'last_login_at' => 'datetime',
        'deactivated_at' => 'datetime',
        'is_active' => 'boolean',
        'notification_email' => 'boolean',
        'notification_absen' => 'boolean',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_picture_url',
        'role_label',
        'status_label',
    ];

    /**
     * Relasi: User has many Attendances
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Accessor: Profile picture URL
     */
    protected function profilePictureUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->profile_picture 
                ? Storage::url($this->profile_picture) 
                : null
        );
    }

    /**
     * Accessor: Role label (Indonesian)
     */
    protected function roleLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->role) {
                'admin' => 'Administrator',
                'pegawai' => 'Pegawai',
                default => 'User',
            }
        );
    }

    /**
     * Accessor: Status label
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->is_active ? 'Aktif' : 'Nonaktif'
        );
    }

    /**
     * Accessor: Initials for avatar
     */
    protected function initials(): Attribute
    {
        return Attribute::make(
            get: fn () => strtoupper(substr($this->name, 0, 1))
        );
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is pegawai
     */
    public function isPegawai(): bool
    {
        return $this->role === 'pegawai';
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    /**
     * Check if user has profile picture
     */
    public function hasProfilePicture(): bool
    {
        return !empty($this->profile_picture);
    }

    /**
     * Get attendance statistics
     */
    public function getAttendanceStats(): array
    {
        $attendances = $this->attendances();

        return [
            'total' => $attendances->count(),
            'hadir' => $attendances->whereNotNull('check_in')->count(),
            'sudah_pulang' => $attendances->whereNotNull('check_out')->count(),
            'terlambat' => $attendances->where('is_late', true)->count(),
            'percentage' => $this->getAttendancePercentage(),
        ];
    }

    /**
     * Get attendance percentage
     */
    public function getAttendancePercentage(): float
    {
        $total = $this->attendances()->count();
        $hadir = $this->attendances()->whereNotNull('check_in')->count();

        return $total > 0 ? round(($hadir / $total) * 100, 2) : 0;
    }

    /**
     * Get total work hours this month
     */
    public function getTotalWorkHoursThisMonth(): int
    {
        $attendances = $this->attendances()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->get();

        $totalMinutes = 0;
        foreach ($attendances as $attendance) {
            if ($attendance->check_in && $attendance->check_out) {
                $totalMinutes += $attendance->check_in->diffInMinutes($attendance->check_out);
            }
        }

        return floor($totalMinutes / 60);
    }

    /**
     * Check if user has been late this month
     */
    public function hasBeenLateThisMonth(): bool
    {
        return $this->attendances()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('is_late', true)
            ->exists();
    }

    /**
     * Get total late count this month
     */
    public function getLateCountThisMonth(): int
    {
        return $this->attendances()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('is_late', true)
            ->count();
    }

    /**
     * Update last login timestamp
     */
    public function updateLastLogin(): void
    {
        $this->update([
            'last_login_at' => now(),
        ]);
    }

    /**
     * Deactivate user account
     */
    public function deactivate(string $reason = null): bool
    {
        return $this->update([
            'is_active' => false,
            'deactivation_reason' => $reason,
            'deactivated_at' => now(),
        ]);
    }

    /**
     * Activate user account
     */
    public function activate(): bool
    {
        return $this->update([
            'is_active' => true,
            'deactivation_reason' => null,
            'deactivated_at' => null,
        ]);
    }

    /**
     * Scope: Filter by role
     */
    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope: Filter active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Filter inactive users
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope: Filter by role (admin)
     */
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    /**
     * Scope: Filter by role (pegawai)
     */
    public function scopePegawai($query)
    {
        return $query->where('role', 'pegawai');
    }

    /**
     * Boot method: Register events
     */
    protected static function boot()
    {
        parent::boot();

        // Update last login on login
        static::retrieved(function ($user) {
            // This can be used to track when user data is retrieved
        });
    }

    /**
     * Get full name (alias)
     */
    public function getFullNameAttribute(): string
    {
        return $this->name;
    }

    /**
     * Get member since date
     */
    public function getMemberSinceAttribute(): string
    {
        return $this->created_at->format('d F Y');
    }

    /**
     * Get last login formatted
     */
    public function getLastLoginFormattedAttribute(): string
    {
        return $this->last_login_at 
            ? $this->last_login_at->diffForHumans() 
            : 'Belum ada';
    }

    /**
     * Check if email is verified
     */
    public function isEmailVerified(): bool
    {
        return !is_null($this->email_verified_at);
    }

    /**
     * Get notification settings
     */
    public function getNotificationSettings(): array
    {
        return [
            'email' => $this->notification_email,
            'absen' => $this->notification_absen,
        ];
    }

    /**
     * Check if user can access admin area
     */
    public function canAccessAdmin(): bool
    {
        return $this->isAdmin() && $this->isActive();
    }

    /**
     * Check if user can access pegawai area
     */
    public function canAccessPegawai(): bool
    {
        return $this->isPegawai() && $this->isActive();
    }

    /**
     * Get avatar URL or initials
     */
    public function getAvatarAttribute(): string
    {
        if ($this->hasProfilePicture()) {
            return $this->profile_picture_url;
        }

        return "https://ui-avatars.com/api/?name={$this->name}&background=6366f1&color=fff&bold=true";
    }

    /**
     * Delete profile picture
     */
    public function deleteProfilePicture(): bool
    {
        if ($this->hasProfilePicture() && Storage::disk('public')->exists($this->profile_picture)) {
            Storage::disk('public')->delete($this->profile_picture);
        }

        return $this->update(['profile_picture' => null]);
    }
}