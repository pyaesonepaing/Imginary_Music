<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;

class EarningsController extends Controller
{
    public function index()
    {
        $vendorId = auth()->user()->vendorProfile->id ?? null;

        $items = OrderItem::with(['order', 'instrument'])
            ->where('vendor_id', $vendorId)
            ->latest()
            ->paginate(10);

        $gross = OrderItem::where('vendor_id', $vendorId)->sum('line_total');

        $platformFeeRate = 0.10;
        $platformFee = $gross * $platformFeeRate;
        $net = $gross - $platformFee;

        return view('vendor.earnings.index', compact(
            'items',
            'gross',
            'platformFee',
            'net'
        ));
    }
}