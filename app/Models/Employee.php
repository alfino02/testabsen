<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'employee_id',
        'department',
        'position',
        'phone',
        'status',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function todayAttendance()
    {
        return $this->attendances()->where('attendance_date', today()->toDateString())->get();
    }

    public function hasCheckedInToday(): bool
    {
        return $this->attendances()
            ->where('attendance_date', today()->toDateString())
            ->where('type', 'check_in')
            ->exists();
    }

    public function hasCheckedOutToday(): bool
    {
        return $this->attendances()
            ->where('attendance_date', today()->toDateString())
            ->where('type', 'check_out')
            ->exists();
    }
}
