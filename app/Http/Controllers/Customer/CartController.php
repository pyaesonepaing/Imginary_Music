<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Instrument;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('customer.cart.index', compact('cart'));
    }

    public function add(Request $request, Instrument $instrument)
    {
        if (!$instrument->is_for_sale) {
            return back()->with('error', 'This instrument is not for sale.');
        }

        if ($instrument->status !== 'available' || $instrument->quantity < 1) {
            return back()->with('error', 'This instrument is out of stock.');
        }

        $cart = session('cart', []);
        $currentQty = isset($cart[$instrument->id]) ? $cart[$instrument->id]['qty'] : 0;

        if (($currentQty + 1) > $instrument->quantity) {
            return back()->with('error', 'Requested quantity exceeds available stock.');
        }

        if (isset($cart[$instrument->id])) {
            $cart[$instrument->id]['qty']++;
        } else {
            $cart[$instrument->id] = [
                'name' => $instrument->name,
                'price' => $instrument->sale_price,
                'qty' => 1,
                'image' => optional($instrument->images->first())->path,
                'brand' => $instrument->brand,
                'model' => $instrument->model,
                'vendor_id' => $instrument->vendor_id,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('success', 'Added to cart.');
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'qty' => 'required|integer|min:1',
    ]);

    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        $cart[$id]['qty'] = $request->qty;
        session()->put('cart', $cart);
    }

    return response()->json([
        'success' => true,
        'cart' => $cart,
    ]);
}

    public function remove(Instrument $instrument)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$instrument->id])) {
            unset($cart[$instrument->id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Item removed.');
    }

    
}