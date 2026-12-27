@extends('layouts.app')

@section('title', 'My orders')

@section('content')
    <h1>My orders</h1>
    @forelse ($orders as $order)
        <section class="card">
            <div class="actions"><h2>Order #{{ $order->id }}</h2><strong>{{ ucfirst($order->status) }}</strong></div>
            <p class="muted">Placed {{ $order->created_at->format('M j, Y g:i A') }}</p>
            <ul>
                @foreach ($order->items as $item)
                    <li>{{ $item->quantity }} × {{ $item->item_name }} — ${{ number_format((float) $item->price * $item->quantity, 2) }}</li>
                @endforeach
            </ul>
            <p class="price">Total: ${{ number_format((float) $order->total, 2) }}</p>
        </section>
    @empty
        <p>You have not placed any orders yet. <a href="{{ route('menuitems.index') }}">Browse the menu</a>.</p>
    @endforelse
@endsection
