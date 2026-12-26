<?php

use App\Models\Order;

test('solo se cancela un pedido pendiente o pagado', function (
    string $status, bool $expected,
) {
    $order = Order::factory()->create(['status' => $status]);

    expect($order->canBeCancelled())->toBe($expected);
})->with([
    ['pending', true],
    ['paid', true],
    ['shipped', false],
    ['cancelled', false],
]);
