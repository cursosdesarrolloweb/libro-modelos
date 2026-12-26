@extends('layout')
@section('title', 'Pedidos')
@section('content')
    <table>
        <tr><th>Pedido</th><th>Cliente</th><th>Estado</th><th>Unidades</th><th>Total</th></tr>
        @foreach ($orders as $order)
            <tr>
                <td><a href="{{ route('orders.show', $order) }}">{{ $order->id }}</a></td>
                <td>{{ $order->user_id }}</td>
                <td>{{ $order->status_label }}</td>
                <td>{{ $order->units_count }}</td>
                <td>{{ $order->formatted_total }}</td>
            </tr>
        @endforeach
    </table>
@endsection
