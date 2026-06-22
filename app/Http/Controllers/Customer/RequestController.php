<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\RefundRequest;
use App\Models\ReturnRecord;
use Illuminate\Support\Collection;

class RequestController extends Controller
{
    public function index()
    {
        $refundRequests = RefundRequest::where('user_id', auth()->id())
            ->latest()
            ->get()
            ->map(function ($refund) {
                return [
                    'id' => $refund->id,
                    'type' => 'refund',
                    'title' => 'Refund Request',
                    'reference' => $refund->order_id
                        ? 'Order #' . $refund->order_id
                        : ($refund->rental_id ? 'Rental #' . $refund->rental_id : '-'),
                    'status' => $refund->status,
                    'amount' => $refund->amount,
                    'date' => $refund->created_at,
                    'view_url' => route('customer.refunds.show', $refund),
                    'note' => $refund->reason,
                ];
            });

        $returnRequests = ReturnRecord::where('user_id', auth()->id())
            ->latest()
            ->get()
            ->map(function ($return) {
                return [
                    'id' => $return->id,
                    'type' => 'return',
                    'title' => 'Return Request',
                    'reference' => class_basename($return->returnable_type) . ' #' . $return->returnable_id,
                    'status' => $return->status,
                    'amount' => null,
                    'date' => $return->requested_at ?? $return->created_at,
                    'view_url' => route('customer.returns.show', $return),
                    'note' => $return->notes,
                ];
            });

        $requests = $refundRequests
            ->concat($returnRequests)
            ->sortByDesc('date')
            ->values();

        return view('customer.requests.index', compact('requests'));
    }
}