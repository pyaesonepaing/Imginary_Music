<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Instrument;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $items = auth()->user()
            ->wishlist()
            ->with(['images','category'])
            ->latest()
            ->paginate(12);

        return view('customer.wishlist.index', compact('items'));
    }

    // ✅ ADD
    public function store(Instrument $instrument)
    {
        auth()->user()->wishlist()->syncWithoutDetaching([$instrument->id]);

        return back()->with('success', 'Added to wishlist.');
    }

    // ✅ REMOVE
    public function destroy(Instrument $instrument)
    {
        auth()->user()->wishlist()->detach($instrument->id);

        return back()->with('success', 'Removed from wishlist.');
    }
}