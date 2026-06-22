<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Instrument;
use Illuminate\Http\Request;

class InstrumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Instrument::with(['category', 'images'])
            ->where('status', 'available')
            ->where('quantity', '>', 0);

        // CATEGORY FILTER (parent + children)
        if ($request->filled('category_id')) {
            $category = Category::with('children')->find($request->category_id);

            if ($category) {
                $categoryIds = collect([$category->id])
                    ->merge($category->children->pluck('id'))
                    ->toArray();

                $query->whereIn('category_id', $categoryIds);
            }
        }

        // BRAND FILTER
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        // TYPE FILTER
        if ($request->filled('type')) {
            if ($request->type === 'sale') {
                $query->where('is_for_sale', true);
            } elseif ($request->type === 'rent') {
                $query->where('is_for_rent', true);
            }
        }

        // SEARCH
        if ($request->filled('q')) {
            $q = trim($request->q);

            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('brand', 'like', "%{$q}%")
                    ->orWhere('model', 'like', "%{$q}%")
                    ->orWhere('colors', 'like', "%{$q}%");
            });
        }

        $instruments = $query->latest()->paginate(12)->withQueryString();

        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->get();

        return view('customer.instruments.index', compact('instruments', 'categories'));
    }

    public function show(Instrument $instrument)
    {
        $instrument->load(['images', 'category', 'vendor']);

        return view('customer.instruments.show', compact('instrument'));
    }
}