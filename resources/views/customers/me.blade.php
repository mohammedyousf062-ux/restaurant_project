@extends('layouts.app')

@section('title', 'My account')

@section('content')
    <div class="card narrow">
        <h1>Hello, {{ $customer->name }}</h1>
        <p>Signed in as {{ $customer->email }}</p>
        <p class="actions">
            <a class="button" href="{{ route('menuitems.index') }}">Browse menu</a>
            <a class="button secondary" href="{{ route('cart.index') }}">View cart</a>
            <a class="button secondary" href="{{ route('orders.customer.index') }}">My orders</a>
        </p>
    </div>
@endsection
