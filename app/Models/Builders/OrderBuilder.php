<?php

namespace App\Models\Builders;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;

class OrderBuilder extends Builder
{
    public function pending(): self
    {
        return $this->where('status', OrderStatus::Pending);
    }

    public function paid(): self
    {
        return $this->where('status', OrderStatus::Paid);
    }

    public function readyToShip(): self
    {
        return $this->paid()->whereNull('tracking_number');
    }
}
