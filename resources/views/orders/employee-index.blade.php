@extends('layouts.app')

@section('title', 'Restaurant orders')

@section('content')
    <h1>Restaurant orders</h1>
    @forelse ($orders as $order)
        <section class="card">
            <div class="actions"><h2>Order #{{ $order->id }} — {{ $order->customer->name }}</h2><strong>{{ ucfirst($order->status) }}</strong></div>
            <p class="muted">{{ $order->customer->email }} · {{ $order->created_at->format('M j, Y g:i A') }}</p>
            <ul>
                @foreach ($order->items as $item)
                    <li>{{ $item->quantity }} × {{ $item->item_name }} — ${{ number_format((float) $item->price * $item->quantity, 2) }}</li>
                @endforeach
            </ul>
            <p class="price">Total: ${{ number_format((float) $order->total, 2) }}</p>
            <form class="actions" method="POST" action="{{ route('orders.status', $order) }}">
                @csrf @method('PATCH')
                <label for="status-{{ $order->id }}">Status</label>
                <select id="status-{{ $order->id }}" name="status" style="max-width: 180px">
                    @foreach (['pending', 'preparing', 'delivered', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button>Update status</button>
            </form>
        </section>
    @empty
        <p>No orders yet.</p>
    @endforelse
@endsection
