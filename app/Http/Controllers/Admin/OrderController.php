<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends AdminController
{
    public function index(Request $request)
    {
        $query = Order::with('user')->withCount('items');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($q) use ($term) {
                $q->where('order_number', 'like', "%{$term}%")
                    ->orWhereHas('user', fn ($uq) => $uq
                        ->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%"));
            });
        }

        $orders = $query->latestFirst()->paginate(15)->withQueryString();

        $counts = Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.orders.index', [
            'orders' => $orders,
            'counts' => $counts,
            'activeStatus' => $request->input('status'),
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'statusHistories.changedBy', 'user']);

        return view('admin.orders.show', ['order' => $order]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $fromLabel = config('crafted.order_statuses.'.$order->status, ucfirst($order->status));

        $order->recordStatusChange(
            $request->input('status'),
            $request->input('note') ?: 'Status updated by '.auth()->user()->name.'.',
            auth()->id(),
        );

        if ($request->input('status') === Order::STATUS_CANCELLED) {
            $order->restoreStock();
        }

        return $this->done(
            'Order '.$order->order_number.' moved from '.$fromLabel.' to '.$order->status_label.'.'
        );
    }
}
