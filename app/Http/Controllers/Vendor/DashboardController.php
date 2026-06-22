<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Instrument;
use App\Models\Order;
use App\Models\OrderItem;

class DashboardController extends Controller
{
    public function index()
    {
        $vendor = auth()->user()->vendorProfile;

        abort_if(!$vendor, 403, 'Vendor profile not found.');

        $vendorId = $vendor->id;

        $instrumentCount = Instrument::where('vendor_id', $vendorId)->count();

        $orderCount = Order::whereHas('items', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->count();

        $pendingOrderCount = Order::whereHas('items', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->whereIn('status', ['paid', 'packed'])->count();

        $completedOrderCount = Order::whereHas('items', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->where('status', 'completed')->count();

        $grossSales = OrderItem::where('vendor_id', $vendorId)->sum('line_total');

        $recentOrders = Order::with(['user', 'items.instrument', 'payment'])
            ->whereHas('items', function ($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('vendor.dashboard', compact(
            'vendor',
            'instrumentCount',
            'orderCount',
            'pendingOrderCount',
            'completedOrderCount',
            'grossSales',
            'recentOrders'
        ));
    }
}