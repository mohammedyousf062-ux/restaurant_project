@extends('layouts.app')

@section('title', 'Your cart')

@section('content')
    <h1>Your cart</h1>
    @if ($items->isEmpty())
        <p>Your cart is empty. <a href="{{ route('menuitems.index') }}">Browse the menu</a>.</p>
    @else
        <table>
            <thead><tr><th>Item</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr></thead>
            <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>${{ number_format((float) $item->price, 2) }}</td>
                    <td>
                        <form class="actions" method="POST" action="{{ route('cart.update', $item) }}">
                            @csrf @method('PATCH')
                            <input type="number" name="quantity" min="1" max="99" value="{{ $item->pivot->quantity }}" style="max-width: 90px">
                            <button class="secondary">Update</button>
                        </form>
                    </td>
                    <td>${{ number_format((float) $item->price * $item->pivot->quantity, 2) }}</td>
                    <td><form method="POST" action="{{ route('cart.destroy', $item) }}">@csrf @method('DELETE')<button class="danger">Remove</button></form></td>
                </tr>
            @endforeach
            </tbody>
            <tfoot><tr><th colspan="3">Total</th><th>${{ $total }}</th><th></th></tr></tfoot>
        </table>
    @endif
    <section class="card">
        <h2>Add items</h2>
        @forelse ($menuItems as $menuItem)
            <form class="actions" method="POST" action="{{ route('cart.store') }}" style="margin: 12px 0">
                @csrf
                <input type="hidden" name="item_id" value="{{ $menuItem->id }}">
                <span>{{ $menuItem->name }} <span class="muted">({{ $menuItem->section->name }})</span> — ${{ number_format((float) $menuItem->price, 2) }}</span>
                <input type="number" name="qty" min="1" max="99" value="1" aria-label="Quantity for {{ $menuItem->name }}" style="max-width: 90px">
                <button>Add</button>
            </form>
        @empty
            <p>No menu items are available.</p>
        @endforelse
    </section>
    @if ($items->isNotEmpty())
        <form method="POST" action="{{ route('orders.store') }}" onsubmit="return confirm('Place this order?')">
            @csrf<button>Place order</button>
        </form>
    @endif
@endsection
