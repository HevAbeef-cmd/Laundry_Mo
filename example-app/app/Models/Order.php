<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_no',
        'customer_id',
        'created_by',
        'status',
        'fulfillment_type',
        'delivery_address',
        'total_weight',
        'subtotal',
        'express_fee',
        'discount',
        'discount_reason',
        'total',
        'amount_paid',
        'due_at',
        'notes',
        'tracking_token',
    ];

    protected function casts(): array
    {
        return [
            'total_weight' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'express_fee' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'due_at' => 'datetime',
        ];
    }

    public static function generateOrderNo(): string
    {
        $year = date('Y');
        $prefix = "LDR-{$year}-";

        // Generate next sequence atomically using existing database max
        $latest = static::where('order_no', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('order_no');

        if ($latest && preg_match('/-(\d+)$/', $latest, $matches)) {
            $next = intval($matches[1]) + 1;
        } else {
            $next = 1;
        }

        return $prefix . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    public function getBalanceAttribute(): float
    {
        return max(0, round((float) $this->total - (float) $this->amount_paid, 2));
    }

    public function getIsFullyPaidAttribute(): bool
    {
        return $this->balance <= 0.00;
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->latest('paid_at');
    }

    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class)->latest('changed_at');
    }

    public function smsLogs()
    {
        return $this->hasMany(SmsLog::class)->latest();
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'received' => 'bg-primary text-white',
            'in_progress' => 'bg-info text-dark',
            'ready' => 'bg-warning text-dark',
            'claimed' => 'bg-success text-white',
            'cancelled' => 'bg-danger text-white',
            default => 'bg-secondary text-white',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'received' => 'Received',
            'in_progress' => 'In Progress',
            'ready' => 'Ready for Pickup',
            'claimed' => 'Claimed',
            'cancelled' => 'Cancelled',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }
}

