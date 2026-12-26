@extends('layout')
@section('title', 'Clientes con pedidos por enviar')
@section('content')
    <ul>
        @foreach ($users as $user)
            <li>{{ $user->name }}</li>
        @endforeach
    </ul>
@endsection
