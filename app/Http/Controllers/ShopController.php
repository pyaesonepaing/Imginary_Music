<?php

namespace App\Http\Controllers;

use App\Models\VendorProfile;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $shops = VendorProfile::latest()->paginate(12);

        return view('shops.index', compact('shops'));
    }

    public function show(Request $request, VendorProfile $vendorProfile)
{
    $query = \App\Models\Instrument::with(['images', 'category'])
        ->where('vendor_id', $vendorProfile->id)
        ->where('status', 'available')
        ->where('quantity', '>', 0);

    if ($request->filled('q')) {
        $q = trim($request->q);

        $query->where(function ($sub) use ($q) {
            $sub->where('name', 'like', "%{$q}%")
                ->orWhere('brand', 'like', "%{$q}%")
                ->orWhere('model', 'like', "%{$q}%")
                ->orWhere('colors', 'like', "%{$q}%");
        });
    }

    if ($request->filled('category_id')) {
        $category = \App\Models\Category::with('children')->find($request->category_id);

        if ($category) {
            $categoryIds = collect([$category->id])
                ->merge($category->children->pluck('id'))
                ->toArray();

            $query->whereIn('category_id', $categoryIds);
        }
    }

    if ($request->filled('type')) {
        if ($request->type === 'sale') {
            $query->where('is_for_sale', true);
        } elseif ($request->type === 'rent') {
            $query->where('is_for_rent', true);
        }
    }

    if ($request->filled('min_price')) {
        $min = (float) $request->min_price;

        $query->where(function ($q) use ($min) {
            $q->where(function ($sub) use ($min) {
                $sub->where('is_for_sale', true)
                    ->where('sale_price', '>=', $min);
            })->orWhere(function ($sub) use ($min) {
                $sub->where('is_for_rent', true)
                    ->where('rental_price_per_day', '>=', $min);
            });
        });
    }

    if ($request->filled('max_price')) {
        $max = (float) $request->max_price;

        $query->where(function ($q) use ($max) {
            $q->where(function ($sub) use ($max) {
                $sub->where('is_for_sale', true)
                    ->where('sale_price', '<=', $max);
            })->orWhere(function ($sub) use ($max) {
                $sub->where('is_for_rent', true)
                    ->where('rental_price_per_day', '<=', $max);
            });
        });
    }

    $instruments = $query->latest()->paginate(12)->withQueryString();

    $categories = \App\Models\Category::with('children')
        ->whereNull('parent_id')
        ->get();

    return view('shops.show', compact('vendorProfile', 'instruments', 'categories'));
}
}