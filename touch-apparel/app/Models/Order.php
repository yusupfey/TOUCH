<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    public const PENDING_PAYMENT = 'PENDING_PAYMENT';
    public const WAITING_VERIFICATION = 'WAITING_VERIFICATION';
    public const PAID = 'PAID';
    public const PROCESSING = 'PROCESSING';
    public const SHIPPED = 'SHIPPED';
    public const COMPLETED = 'COMPLETED';
    public const REJECTED_PAYMENT = 'REJECTED_PAYMENT';
    public const CANCELLED = 'CANCELLED';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'total' => 'integer',
            'shipped_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function canUploadProof(): bool
    {
        return in_array($this->status, [self::PENDING_PAYMENT, self::REJECTED_PAYMENT], true);
    }

    public function canShip(): bool
    {
        return $this->status === self::PAID;
    }

    public function canComplete(): bool
    {
        return $this->status === self::SHIPPED;
    }
}
