<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Instrument;
use App\Models\LoyaltyAccount;
use App\Models\LoyaltyPointRange;
use App\Models\LoyaltyTransaction;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        return view('customer.checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'region' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'order_notes' => ['nullable', 'string'],

            'payment_method' => ['required', 'in:cash,card,kpay,wavepay,other'],
            'payment_reference' => ['nullable', 'string', 'max:255'],

            'coupon_code' => ['nullable', 'string', 'max:100'],
            'points_to_use' => ['nullable', 'numeric', 'min:0'],
        ]);

        $cart = session('cart', []);
        $user = auth()->user();

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        if (in_array($request->payment_method, ['kpay', 'wavepay', 'card', 'other']) && !$request->payment_reference) {
            return back()
                ->withErrors(['payment_reference' => 'Transaction reference is required for this payment method.'])
                ->withInput();
        }

        try {
            $order = DB::transaction(function () use ($request, $cart, $user) {
                $subtotal = 0;
                $shippingFee = 5.00;
                $discountAmount = 0;
                $coupon = null;
                $couponCode = null;
                $pointsUsed = (float) ($request->points_to_use ?? 0);

                $preparedItems = [];

                foreach ($cart as $instrumentId => $item) {
                    $instrument = Instrument::find($instrumentId);

                    if (!$instrument) {
                        throw new \Exception("Instrument #{$instrumentId} not found.");
                    }

                    if (!$instrument->is_for_sale) {
                        throw new \Exception("{$instrument->name} is not available for sale.");
                    }

                    if ($instrument->status !== 'available' || $instrument->quantity < 1) {
                        throw new \Exception("{$instrument->name} is not currently available.");
                    }

                    $qty = max(1, (int) ($item['qty'] ?? 1));

                    if ($qty > $instrument->quantity) {
                        throw new \Exception("Only {$instrument->quantity} unit(s) of {$instrument->name} are available.");
                    }

                    $unitPrice = (float) ($item['price'] ?? $instrument->sale_price);
                    $lineTotal = $unitPrice * $qty;

                    $subtotal += $lineTotal;

                    $preparedItems[] = [
                        'instrument' => $instrument,
                        'instrument_id' => $instrument->id,
                        'vendor_id' => $item['vendor_id'] ?? $instrument->vendor_id ?? null,
                        'qty' => $qty,
                        'unit_price' => $unitPrice,
                        'line_total' => $lineTotal,
                    ];
                }

                if ($request->filled('coupon_code')) {
                    $couponCode = trim($request->coupon_code);

                    $coupon = Coupon::where('code', $couponCode)
                        ->where('is_active', true)
                        ->first();

                    if (!$coupon) {
                        throw new \Exception('Invalid coupon code.');
                    }

                    if ($coupon->valid_from && now()->lt($coupon->valid_from->startOfDay())) {
                        throw new \Exception('This coupon is not active yet.');
                    }

                    if ($coupon->valid_until && now()->gt($coupon->valid_until->endOfDay())) {
                        throw new \Exception('This coupon has expired.');
                    }

                    if ($coupon->max_usage !== null && ($coupon->used_count ?? 0) >= $coupon->max_usage) {
                        throw new \Exception('This coupon has reached its usage limit.');
                    }

                    if ($coupon->min_order_amount !== null && $subtotal < $coupon->min_order_amount) {
                        throw new \Exception('Your order does not meet the minimum amount for this coupon.');
                    }

                    if ($coupon->discount_type === 'percentage') {
                        $discountAmount += ($subtotal * ((float) $coupon->discount_value / 100));
                    } else {
                        $discountAmount += (float) $coupon->discount_value;
                    }
                }

                $loyaltyAccount = LoyaltyAccount::firstOrCreate(
                    ['user_id' => $user->id],
                    ['balance_points' => 0]
                );

                if ($pointsUsed > 0) {
                    if ($pointsUsed > $loyaltyAccount->balance_points) {
                        throw new \Exception('You do not have enough loyalty points.');
                    }

                    $discountAmount += ($pointsUsed / 1.5);
                }

                $preDiscountTotal = $subtotal + $shippingFee;

                if ($discountAmount > $preDiscountTotal) {
                    $discountAmount = $preDiscountTotal;
                }

                $total = max(0, $preDiscountTotal - $discountAmount);

                $order = Order::create([
                    'user_id' => $user->id,
                    'subtotal' => $subtotal,
                    'shipping_fee' => $shippingFee,
                    'discount_amount' => $discountAmount,
                    'coupon_code' => $couponCode,
                    'points_used' => $pointsUsed,
                    'total' => $total,
                    'status' => $request->payment_method === 'cash' ? 'paid' : 'pending_payment',
                    'full_name' => $request->full_name,
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'region' => $request->region,
                    'address' => $request->address,
                    'notes' => $request->order_notes,
                ]);

                foreach ($preparedItems as $row) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'instrument_id' => $row['instrument_id'],
                        'vendor_id' => $row['vendor_id'],
                        'qty' => $row['qty'],
                        'unit_price' => $row['unit_price'],
                        'line_total' => $row['line_total'],
                    ]);

                    $instrument = $row['instrument'];

                    if ($instrument->quantity < $row['qty']) {
                        throw new \Exception("Not enough stock for {$instrument->name}.");
                    }

                    $newQty = $instrument->quantity - $row['qty'];

                    $instrument->update([
                        'quantity' => $newQty,
                        'status' => $newQty > 0 ? 'available' : 'sold',
                    ]);
                }

                Payment::create([
                    'payable_type' => Order::class,
                    'payable_id' => $order->id,
                    'amount' => $total,
                    'method' => $request->payment_method,
                    'status' => $request->payment_method === 'cash' ? 'paid' : 'pending',
                    'reference' => $request->payment_reference,
                ]);

                if ($coupon) {
                    $coupon->increment('used_count');
                }

                if ($pointsUsed > 0) {
                    $loyaltyAccount->decrement('balance_points', $pointsUsed);

                    LoyaltyTransaction::create([
                        'user_id' => $user->id,
                        'type' => 'redeem',
                        'source_type' => 'order',
                        'source_id' => $order->id,
                        'points' => $pointsUsed,
                        'note' => 'Redeemed for order #' . $order->id,
                    ]);
                }

                $earnedPoints = $this->calculateEarnedPoints($subtotal, 'purchase');

                if ($earnedPoints > 0) {
                    $loyaltyAccount->increment('balance_points', $earnedPoints);

                    LoyaltyTransaction::create([
                        'user_id' => $user->id,
                        'type' => 'earn',
                        'source_type' => 'order',
                        'source_id' => $order->id,
                        'points' => $earnedPoints,
                        'note' => 'Earned from order #' . $order->id,
                    ]);
                }

                session()->forget('cart');

                return $order;
            });

            return redirect()
                ->route('customer.orders.show', $order)
                ->with('success', 'Order placed successfully.');
        } catch (\Throwable $e) {
            Log::error('Checkout failed', [
                'message' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Checkout failed: ' . $e->getMessage())
                ->withInput();
        }
    }

    private function calculateEarnedPoints(float $amount, string $actionType = 'purchase'): float
    {
        $range = LoyaltyPointRange::query()
            ->where('action_type', $actionType)
            ->where('is_active', true)
            ->where('min_amount', '<=', $amount)
            ->where(function ($q) use ($amount) {
                $q->whereNull('max_amount')
                    ->orWhere('max_amount', '>=', $amount);
            })
            ->orderByDesc('min_amount')
            ->first();

        return $range ? (float) $range->points_awarded : 0;
    }
}