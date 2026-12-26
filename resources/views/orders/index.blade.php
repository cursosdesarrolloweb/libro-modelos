@extends('layout')
@section('title', 'Pedidos')
@section('content')
    <table>
        <tr><th>Pedido</th><th>Cliente</th><th>Estado</th><th>Unidades</th><th>Total</th></tr>
        @foreach ($orders as $order)
            <tr>
                <td><a href="{{ route('orders.show', $order) }}">{{ $order->id }}</a></td>
                <td>{{ $order->user_id }}</td>
                <td><span class="{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                <td>{{ $order->units_count ?? 0 }}</td>
                <td>{{ $order->formatted_total }}</td>
            </tr>
        @endforeach
    </table>
@endsection
