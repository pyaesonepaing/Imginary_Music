<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RefundRequest;
use Illuminate\Http\Request;

class RefundController extends Controller
{
    public function index()
    {
        $refundRequests = RefundRequest::with(['user'])
            ->latest()
            ->paginate(10);

        return view('admin.refunds.index', compact('refundRequests'));
    }

    public function show(RefundRequest $refund)
    {
        $refund->load(['user', 'order', 'rental']);

        return view('admin.refunds.show', [
            'refundRequest' => $refund
        ]);
    }

    public function updateStatus(Request $request, RefundRequest $refund)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,paid'],
        ]);

        $refund->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.refunds.show', $refund)
            ->with('success', 'Refund status updated successfully.');
    }
}