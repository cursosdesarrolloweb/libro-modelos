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
        return $this->paid()
            ->whereNull('tracking_number')
            ->whereNotNull('shipping_address');
    }

    public function priority(): self
    {
        return $this->where(fn (self $query) => $query
            ->where('total', '>=', 50000)
            ->orWhere('status_changed_at', '<=', now()->subDays(3))
        );
    }
}
