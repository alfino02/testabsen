<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'qr_code_id',
        'attendance_date',
        'type',
        'time_recorded',
        'status',
        'late_minutes',
        'latitude',
        'longitude',
        'distance_from_office',
        'is_within_radius',
        'device_info',
        'ip_address',
        'notes',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'is_within_radius' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function qrCode(): BelongsTo
    {
        return $this->belongsTo(QrCode::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'on_time' => 'Tepat Waktu',
            'late' => 'Terlambat',
            'early_leave' => 'Pulang Awal',
            default => '-',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'check_in' ? 'Masuk' : 'Pulang';
    }
}
