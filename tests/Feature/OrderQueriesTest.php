<?php

use App\Models\Order;

test('un cliente solo ve sus pedidos prioritarios', function () {
    $data = [
        'status' => 'paid',
        'status_changed_at' => now()->subDays(4),
    ];
    $order = Order::factory()->createQuietly($data);
    Order::factory()->createQuietly($data);

    $orders = $order->user->orders()->paid()->priority()->get();

    expect($orders->modelKeys())->toBe([$order->id]);
});
