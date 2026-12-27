<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function store(): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();
        $items = $customer->cartItems()->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        DB::transaction(function () use ($customer, $items): void {
            $totalCents = $items->sum(fn (MenuItem $item) => (int) round((float) $item->price * 100) * $item->pivot->quantity);
            $order = $customer->orders()->create([
                'status' => 'pending',
                'total' => number_format($totalCents / 100, 2, '.', ''),
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'menu_item_id' => $item->id,
                    'item_name' => $item->name,
                    'price' => $item->price,
                    'quantity' => $item->pivot->quantity,
                ]);
            }

            $customer->cartItems()->detach();
        });

        return redirect()->route('orders.customer.index')->with('success', 'Your order has been placed.');
    }

    public function customerIndex(): View
    {
        $orders = Auth::guard('customer')->user()->orders()->with('items')->latest()->get();

        return view('orders.customer-index', ['orders' => $orders]);
    }

    public function employeeIndex(): View
    {
        return view('orders.employee-index', [
            'orders' => Order::with(['customer', 'items'])->latest()->get(),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,preparing,delivered,cancelled'],
        ]);

        $order->update($data);

        return redirect()->route('orders.employee.index')->with('success', 'Order status updated.');
    }
}
