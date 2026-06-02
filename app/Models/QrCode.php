<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class QrCode extends Model
{
    protected $fillable = [
        'token',
        'type',
        'valid_date',
        'expires_at',
        'is_active',
        'qr_image_base64',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'valid_date' => 'date',
        'expires_at' => 'datetime',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Generate a unique secure token
     */
    public static function generateToken(): string
    {
        do {
            $token = Str::random(32) . '-' . time();
        } while (self::where('token', $token)->exists());

        return $token;
    }

    /**
     * Check if QR code is still valid
     */
    public function isValid(): bool
    {
        return $this->is_active &&
            $this->valid_date->isToday() &&
            $this->expires_at->isFuture();
    }

    /**
     * Deactivate all QR codes of the same type for today
     */
    public static function deactivateTodayByType(string $type): void
    {
        self::where('type', $type)
            ->where('valid_date', today()->toDateString())
            ->update(['is_active' => false]);
    }

    /**
     * Get active QR for today by type
     */
    public static function getActiveToday(string $type): ?self
    {
        return self::where('type', $type)
            ->where('valid_date', today()->toDateString())
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->first();
    }
}
