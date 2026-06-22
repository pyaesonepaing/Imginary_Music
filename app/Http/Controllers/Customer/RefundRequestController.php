<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\RefundRequest;
use Illuminate\Http\Request;

class RefundRequestController extends Controller
{
    public function index()
    {
        $refundRequests = RefundRequest::where('user_id', auth()->id())
        ->latest()
        ->paginate(10);

    return view('customer.refunds.index', compact('refundRequests'));
    }

    public function create(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        return view('customer.refunds.create', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:' . $order->total],
            'reason' => ['nullable', 'string'],
        ]);

        $exists = RefundRequest::where('user_id', auth()->id())
            ->where('order_id', $order->id)
            ->whereNotIn('status', ['rejected', 'paid'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'A refund request already exists for this order.');
        }

        RefundRequest::create([
            'user_id' => auth()->id(),
            'order_id' => $order->id,
            'amount' => $data['amount'],
            'reason' => $data['reason'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('customer.refunds.index')
            ->with('success', 'Refund request submitted successfully.');
    }

    public function show(RefundRequest $refundRequest)
    {
        abort_unless($refundRequest->user_id === auth()->id(), 403);

        return view('customer.refunds.show', compact('refundRequest'));
    }
}