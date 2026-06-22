<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::latest()->paginate(10);

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        return view('admin.payments.show', compact('payment'));
    }

    public function updateStatus(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => ['required', 'in:pending,paid,failed,refunded'],
        ]);

        $payment->update([
            'status' => $request->status,
        ]);

        if ($payment->payable_type === Order::class) {
            $order = Order::find($payment->payable_id);

            if ($order) {
                if ($request->status === 'paid' && $order->status === 'pending_payment') {
                    $order->update(['status' => 'paid']);
                }

                if ($request->status === 'failed' && $order->status === 'pending_payment') {
                    $order->update(['status' => 'cancelled']);
                }

                if ($request->status === 'refunded') {
                    $order->update(['status' => 'cancelled']);
                }
            }
        }

        if ($payment->payable_type === Rental::class) {
            $rental = Rental::find($payment->payable_id);

            if ($rental) {
                if ($request->status === 'paid' && $rental->status === 'pending_payment') {
                    $rental->update(['status' => 'approved']);
                }

                if ($request->status === 'failed') {
                    $rental->update(['status' => 'cancelled']);
                }
            }
        }

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', 'Payment status updated successfully.');
    }
}