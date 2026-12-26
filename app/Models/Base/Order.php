<?php

namespace App\Models\Base;

use App\Enums\OrderStatus;
use App\Models\Concerns\HasFormattedTotal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

abstract class Order extends Model
{
    use HasFactory, HasFormattedTotal;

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
}
