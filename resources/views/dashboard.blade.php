@extends('layout')
@section('title', 'Panel de ventas')
@section('content')
    <p>Pedidos pendientes: {{ $pending }}</p>
    <p>Pedidos pagados: {{ $paid }}</p>
    <p>Pedidos por enviar: {{ $toShip }}</p>
@endsection
