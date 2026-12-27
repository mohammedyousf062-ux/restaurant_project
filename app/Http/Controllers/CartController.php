<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $items = Auth::guard('customer')->user()->cartItems()->with('section')->orderBy('name')->get();
        $totalCents = $items->sum(fn (MenuItem $item) => (int) round((float) $item->price * 100) * $item->pivot->quantity);

        return view('cart.index', [
            'items' => $items,
            'total' => number_format($totalCents / 100, 2, '.', ''),
            'menuItems' => MenuItem::with('section')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer', 'exists:menu_items,id'],
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $customer = Auth::guard('customer')->user();
        $item = MenuItem::query()->findOrFail((int) $data['item_id']);
        $current = (int) (DB::table('cartsitems')
            ->where('customer_id', $customer->getKey())
            ->where('item_id', $item->getKey())
            ->value('quantity') ?? 0);
        $quantity = min(99, $current + $data['qty']);

        $customer->cartItems()->syncWithoutDetaching([$item->id => ['quantity' => $quantity]]);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $customer = Auth::guard('customer')->user();

        if (! $customer->cartItems()->whereKey($menuItem->id)->exists()) {
            abort(404);
        }

        $customer->cartItems()->updateExistingPivot($menuItem->id, ['quantity' => $data['quantity']]);

        return redirect()->route('cart.index')->with('success', 'Cart quantity updated.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        Auth::guard('customer')->user()->cartItems()->detach($menuItem->id);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }
}
