<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()
            ->orders()
            ->with('items')
            ->paginate(8);

        return view('orders.index', ['orders' => $orders]);
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()->isAdmin(), 403);

        $order->load(['items', 'statusHistories.changedBy']);

        return view('orders.show', ['order' => $order]);
    }

    public function cancel(Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if (! $order->is_cancellable_by_customer) {
            return back()->with('error', 'This order has already moved into crafting, so it can no longer be cancelled online. Please contact us.');
        }

        $order->recordStatusChange(
            Order::STATUS_CANCELLED,
            'Cancelled by the customer.',
            auth()->id(),
        );

        $order->restoreStock();

        return back()->with('success', 'Your order has been cancelled.');
    }
}
