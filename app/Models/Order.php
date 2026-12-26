<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Mail\OrderShippedMail;
use App\Models\Builders\OrderBuilder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Mail;

class Order extends Base\Order
{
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

    public function newEloquentBuilder($query): OrderBuilder
    {
        return new OrderBuilder($query);
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [
            OrderStatus::Pending,
            OrderStatus::Paid,
        ], true);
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
}
