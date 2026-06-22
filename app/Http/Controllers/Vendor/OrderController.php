<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
{
    $vendorId = auth()->user()->vendorProfile->id ?? null;

    $orders = Order::with(['user', 'items.instrument', 'payment'])
        ->whereHas('items', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })
        ->when($request->date, function ($query, $date) {
            $query->whereDate('created_at', $date);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('vendor.orders.index', compact('orders'));
}

    public function show(Order $order)
    {
        $vendorId = auth()->user()->vendorProfile->id ?? null;

        $order->load(['user', 'items.instrument', 'payment']);

        $vendorItems = $order->items->where('vendor_id', $vendorId);

        abort_if($vendorItems->isEmpty(), 403);

        return view('vendor.orders.show', compact('order', 'vendorItems'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $vendorId = auth()->user()->vendorProfile->id ?? null;

        $hasVendorItems = $order->items()->where('vendor_id', $vendorId)->exists();

        abort_if(!$hasVendorItems, 403);

        $request->validate([
            'status' => ['required', 'in:paid,packed,shipped,completed'],
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('vendor.orders.show', $order)
            ->with('success', 'Order status updated successfully.');
    }
}