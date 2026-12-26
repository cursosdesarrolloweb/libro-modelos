@use('App\Enums\OrderStatus')
@extends('layout')
@section('title', 'Pedido '.$order->id)
@section('content')
    <p>Estado: <span class="{{ $order->status->color() }}">{{ $order->status->label() }}</span></p>
    <p>Último cambio: {{ $order->status_changed_at?->format('d/m/Y H:i') }}</p>
    <p>Unidades: {{ $order->units_count ?? 0 }}</p>
    <p>Total: {{ $order->formatted_total }}</p>
    <p>Envío: {{ $order->shipping_address['city'] ?? 'Recogida en la tienda' }}</p>
    @foreach ($invoices as $invoice)
        <p>Factura {{ $invoice->number }}: {{ $invoice->formatted_total }}</p>
    @endforeach

    @if ($order->status === OrderStatus::Pending)
        <form method="post" action="{{ route('orders.cancel', $order) }}">
            @csrf
            <button>Cancelar pedido</button>
        </form>
    @endif

    @if ($order->status === OrderStatus::Paid)
        <form method="post" action="{{ route('orders.ship', $order) }}">
            @csrf
            <input name="tracking_number" placeholder="Número de seguimiento" required>
            <button>Enviar pedido</button>
        </form>
    @endif
@endsection
