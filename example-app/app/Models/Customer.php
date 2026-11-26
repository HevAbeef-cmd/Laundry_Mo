<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'address',
        'sms_consent',
        'consent_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'sms_consent' => 'boolean',
            'consent_at' => 'datetime',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class)->latest();
    }

    public function smsLogs()
    {
        return $this->hasMany(SmsLog::class)->latest();
    }

    /**
     * Normalize Philippine phone numbers to +639XXXXXXXXX or 09XXXXXXXXX
     */
    public static function normalizePhone(?string $phone): string
    {
        if (!$phone) {
            return '';
        }
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($digits, '639') && strlen($digits) === 12) {
            return '+'.$digits;
        }
        if (str_starts_with($digits, '09') && strlen($digits) === 11) {
            return '+63'.substr($digits, 1);
        }
        if (str_starts_with($digits, '9') && strlen($digits) === 10) {
            return '+63'.$digits;
        }
        return '+'.$digits;
    }

    public function getMaskedPhoneAttribute(): string
    {
        $phone = $this->phone;
        if (strlen($phone) >= 7) {
            return substr($phone, 0, 4) . '***' . substr($phone, -4);
        }
        return $phone;
    }
}

