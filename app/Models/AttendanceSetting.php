<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    protected $fillable = [
        'check_in_start',
        'check_in_end',
        'check_out_start',
        'check_out_end',
        'late_tolerance_minutes',
        'location_lat',
        'location_lng',
        'location_radius_meters',
        'location_name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'location_lat' => 'float',
        'location_lng' => 'float',
    ];

    /**
     * Get the active settings or create default
     */
    public static function getActive(): self
    {
        return self::where('is_active', true)->first() ?? self::create([
            'check_in_start' => '07:00:00',
            'check_in_end' => '09:00:00',
            'check_out_start' => '16:00:00',
            'check_out_end' => '20:00:00',
            'late_tolerance_minutes' => 15,
            'location_radius_meters' => 100,
            'is_active' => true,
        ]);
    }

    /**
     * Determine status for a given check-in time
     */
    public function getCheckInStatus(string $time): array
    {
        $checkInStart = strtotime($this->check_in_start);
        $onTimeDeadline = strtotime($this->check_in_start) + ($this->late_tolerance_minutes * 60);
        $checkInEnd = strtotime($this->check_in_end);
        $currentTime = strtotime($time);

        if ($currentTime < $checkInStart) {
            return ['status' => 'too_early', 'late_minutes' => 0];
        }

        if ($currentTime > $checkInEnd) {
            return ['status' => 'too_late', 'late_minutes' => 0];
        }

        if ($currentTime <= $onTimeDeadline) {
            return ['status' => 'on_time', 'late_minutes' => 0];
        }

        $lateMinutes = (int) round(($currentTime - $onTimeDeadline) / 60);
        return ['status' => 'late', 'late_minutes' => $lateMinutes];
    }

    /**
     * Calculate distance between two coordinates in meters (Haversine formula)
     */
    public static function calculateDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}
