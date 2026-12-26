<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = ['order_id', 'number', 'total'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    protected function formattedTotal(): Attribute
    {
        return Attribute::make(
            get: fn () => number_format($this->total / 100, 2).' €',
        );
    }
}
