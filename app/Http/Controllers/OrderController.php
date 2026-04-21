<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category', 'All');
        $menuItems = $category === 'All'
            ? MenuItem::where('available', true)->get()
            : MenuItem::where('available', true)->where('category', $category)->get();

        $categories = MenuItem::where('available', true)->distinct()->pluck('category');
        $myOrders = Order::where('user_id', Auth::id())
            ->with('orderItems.menuItem')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('menuItems', 'categories', 'category', 'myOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'                  => 'required|array|min:1',
            'items.*.menu_item_id'   => 'required|exists:menu_items,id',
            'items.*.quantity'       => 'required|integer|min:1',
            'payment_method'         => 'required|in:cash,gcash',
            'notes'                  => 'nullable|string|max:500',
        ]);

        $total = 0;
        $orderItemsData = [];

        foreach ($request->items as $item) {
            $menuItem = MenuItem::findOrFail($item['menu_item_id']);
            $subtotal = $menuItem->price * $item['quantity'];
            $total += $subtotal;
            $orderItemsData[] = [
                'menu_item_id' => $menuItem->id,
                'quantity'     => $item['quantity'],
                'price'        => $menuItem->price,
            ];
        }

        $order = Order::create([
            'user_id'        => Auth::id(),
            'total_amount'   => $total,
            'status'         => 'pending',
            'payment_method' => $request->payment_method,
            'payment_status' => 'paid', // NEW
            'notes'          => $request->notes,
        ]);

        foreach ($orderItemsData as $itemData) {
            $order->orderItems()->create($itemData);
        }

        return redirect()->route('dashboard')->with('success', 'Order placed successfully! 🎉');
    }

    public function destroy(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized action.');
        }

        if ($order->status !== 'pending') {
            return redirect()->route('dashboard')->with('error', 'You can only cancel pending orders.');
        }

        $order->delete();

        return redirect()->route('dashboard')->with('success', 'Order cancelled successfully!');
    }
}