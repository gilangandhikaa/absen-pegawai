<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'check_in',
        'check_out',
        'is_late',
        'notes',
        'leave_type',
        'leave_reason',
        'leave_attachment',
        'leave_status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'is_late' => 'boolean',
        'tanggal' => 'date',
        'leave_status' => 'string',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'status',
        'duration',
        'formatted_check_in',
        'formatted_check_out',
    ];

    /**
     * Relasi: Attendance belongs to User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor: Status absensi
     */
    protected function status(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->leave_type) {
                    return $this->leave_status === 'approved' ? $this->leave_type : 'menunggu';
                }
                
                if ($this->check_out) {
                    return 'sudah_pulang';
                }
                
                if ($this->check_in) {
                    return 'hadir';
                }
                
                return 'belum_absen';
            }
        );
    }

    /**
     * Accessor: Durasi kerja (dalam menit)
     */
    protected function duration(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->check_in || !$this->check_out) {
                    return 0;
                }

                return $this->check_in->diffInMinutes($this->check_out);
            }
        );
    }

    /**
     * Accessor: Format jam masuk
     */
    protected function formattedCheckIn(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->check_in ? $this->check_in->format('H:i') : '-'
        );
    }

    /**
     * Accessor: Format jam keluar
     */
    protected function formattedCheckOut(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->check_out ? $this->check_out->format('H:i') : '-'
        );
    }

    /**
     * Scope: Filter by date
     */
    public function scopeDate($query, $date)
    {
        return $query->whereDate('created_at', $date);
    }

    /**
     * Scope: Filter by user
     */
    public function scopeUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Filter by status hadir
     */
    public function scopeHadir($query)
    {
        return $query->whereNotNull('check_in');
    }

    /**
     * Scope: Filter by status sudah pulang
     */
    public function scopeSudahPulang($query)
    {
        return $query->whereNotNull('check_out');
    }

    /**
     * Scope: Filter by terlambat
     */
    public function scopeTerlambat($query)
    {
        return $query->where('is_late', true);
    }

    /**
     * Scope: Filter by month
     */
    public function scopeMonth($query, $month, $year = null)
    {
        $year = $year ?? now()->year;
        return $query->whereYear('created_at', $year)
                     ->whereMonth('created_at', $month);
    }

    /**
     * Scope: Filter by date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Check if user is late
     */
    public function isLate(): bool
    {
        if (!$this->check_in) {
            return false;
        }

        $officeHour = Carbon::createFromTime(8, 0); // 08:00
        $checkInTime = Carbon::parse($this->check_in)->setDate(
            $officeHour->year,
            $officeHour->month,
            $officeHour->day
        );

        return $checkInTime->greaterThan($officeHour);
    }

    /**
     * Get work duration in hours and minutes
     */
    public function getDurationFormatted(): string
    {
        if (!$this->check_in || !$this->check_out) {
            return '-';
        }

        $hours = floor($this->duration / 60);
        $minutes = $this->duration % 60;

        return "{$hours} jam {$minutes} menit";
    }

    /**
     * Check if attendance is complete (check in & check out)
     */
    public function isComplete(): bool
    {
        return $this->check_in && $this->check_out;
    }

    /**
     * Get attendance date
     */
    public function getTanggalAttribute(): string
    {
        return $this->created_at->format('Y-m-d');
    }

    /**
     * Check if on leave
     */
    public function isOnLeave(): bool
    {
        return !empty($this->leave_type);
    }

    /**
     * Get leave status label
     */
    public function getLeaveStatusLabelAttribute(): string
    {
        return match($this->leave_status) {
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'pending' => 'Menunggu',
            default => 'Menunggu',
        };
    }

    /**
     * Boot method: Auto-detect terlambat saat create/update
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($attendance) {
            if ($attendance->check_in) {
                $attendance->is_late = $attendance->isLate();
            }
        });

        static::updating(function ($attendance) {
            if ($attendance->isDirty('check_in')) {
                $attendance->is_late = $attendance->isLate();
            }
        });
    }
}