@extends('layouts.app')

@section('title', $menuItem->name)

@section('content')
    <article class="card narrow">
        <p><a href="{{ route('menuitems.index') }}">← Menu</a></p>
        <p class="muted">{{ $menuItem->section->name }}</p>
        <h1>{{ $menuItem->name }}</h1>
        <p>{{ $menuItem->description }}</p>
        <p class="price">${{ number_format((float) $menuItem->price, 2) }}</p>
        @auth('customer')
            <form method="POST" action="{{ route('cart.store') }}" class="actions">
                @csrf
                <input type="hidden" name="item_id" value="{{ $menuItem->id }}">
                <label for="qty">Quantity</label>
                <input id="qty" type="number" name="qty" min="1" max="99" value="1" style="max-width: 100px">
                <button>Add to cart</button>
            </form>
        @else
            <p><a href="{{ route('customers.login') }}">Log in as a customer</a> to add this item to your cart.</p>
        @endauth
    </article>
@endsection
