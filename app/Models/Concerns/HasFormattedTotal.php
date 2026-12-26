<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasFormattedTotal
{
    protected function formattedTotal(): Attribute
    {
        return Attribute::make(
            get: fn () => number_format(
                $this->total / 100, 2, ',', '.'
            ).' €',
        );
    }
}
