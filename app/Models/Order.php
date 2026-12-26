<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Mail\OrderShippedMail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Mail;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'status', 'total', 'shipping_address',
        'tracking_number', 'shipped_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'shipping_address' => 'array',
            'shipped_at' => 'datetime',
            'status_changed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Order $order) {
            if ($order->isDirty('status')) {
                $order->status_changed_at = now();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    protected function formattedTotal(): Attribute
    {
        return Attribute::make(
            get: fn () => number_format(
                $this->total / 100, 2, ',', '.'
            ).' €',
        );
    }

    public function scopePending(Builder $query): void
    {
        $query->where('status', OrderStatus::Pending);
    }

    public function scopePaid(Builder $query): void
    {
        $query->where('status', OrderStatus::Paid);
    }

    public function scopePriority(Builder $query): void
    {
        $query->where('total', '>=', 50000)
            ->orWhere('status_changed_at', '<=', now()->subDays(3));
    }

    public function markAsShipped(string $trackingNumber): void
    {
        $this->update([
            'status' => OrderStatus::Shipped,
            'tracking_number' => $trackingNumber,
            'shipped_at' => now(),
        ]);

        Mail::to($this->user)->queue(new OrderShippedMail($this));
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [
            OrderStatus::Pending,
            OrderStatus::Paid,
        ], true);
    }

    public function scopeReadyToShip(Builder $query): void
    {
        $query->where('status', OrderStatus::Paid)
            ->whereNull('tracking_number');
    }
}
