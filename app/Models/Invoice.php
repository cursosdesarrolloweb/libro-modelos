<?php

namespace App\Models;

use App\Models\Concerns\HasFormattedTotal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    use HasFormattedTotal;

    protected $fillable = ['order_id', 'number', 'total'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
