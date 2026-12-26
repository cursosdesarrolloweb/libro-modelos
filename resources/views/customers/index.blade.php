@extends('layout')
@section('title', 'Clientes con pedidos por enviar')
@section('content')
    <ul>
        @foreach ($users as $user)
            <li>{{ $user->name }}: {{ $user->orders_to_ship_count }}</li>
        @endforeach
    </ul>
@endsection
