<?php

namespace App\Http\Controllers;

use App\Actions\CancelOrderAction;
use App\Actions\ShipOrderAction;
use App\Enums\OrderStatus;
use App\Http\Requests\ShipOrderRequest;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::withSum('items as units_count', 'quantity')
            ->latest()->take(50)->get();

        return view('orders.index', ['orders' => $orders]);
    }

    public function cancelled(): View
    {
        $orders = Order::where('status', OrderStatus::Cancelled)->get();

        return view('orders.list', ['title' => 'Pedidos cancelados', 'orders' => $orders]);
    }

    public function toShip(): View
    {
        $orders = Order::readyToShip()->oldest()->get();

        return view('orders.list', ['title' => 'Pedidos por enviar', 'orders' => $orders]);
    }

    public function priority(Request $request): View
    {
        $orders = $request->user()->orders()->paid()->priority()->get();

        return view('orders.list', ['title' => 'Pedidos prioritarios', 'orders' => $orders]);
    }

    public function show(Order $order): View
    {
        $order->loadSum('items as units_count', 'quantity');

        return view('orders.show', [
            'order' => $order,
            'invoices' => Invoice::where('order_id', $order->id)->get(),
        ]);
    }

    public function cancel(
        Order $order,
        CancelOrderAction $cancelOrder,
    ): RedirectResponse {
        abort_unless($order->canBeCancelled(), 403);

        $cancelOrder($order);

        return back();
    }

    public function ship(
        Order $order,
        ShipOrderRequest $request,
        ShipOrderAction $shipOrder,
    ): RedirectResponse {
        $shipOrder($order, $request->validated('tracking_number'));

        return back();
    }
}
