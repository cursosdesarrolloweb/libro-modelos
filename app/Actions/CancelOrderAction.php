<?php

namespace App\Actions;

use App\Enums\OrderStatus;
use App\Models\Order;

class CancelOrderAction
{
    public function __invoke(Order $order): void
    {
        $order->changeStatus(OrderStatus::Cancelled);
    }
}
