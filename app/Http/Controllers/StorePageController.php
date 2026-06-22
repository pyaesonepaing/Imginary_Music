<?php

namespace App\Http\Controllers;

use App\Models\Instrument;
use Illuminate\Http\Request;

class StorePageController extends Controller
{
    public function brands()
    {
        $brands = Instrument::query()
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->select('brand')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        return view('store.brands.index', compact('brands'));
    }

    public function news()
    {
        $latestInstruments = Instrument::with(['category', 'images'])
            ->latest()
            ->take(8)
            ->get();

        return view('store.news.index', compact('latestInstruments'));
    }

    public function explore()
    {
        $featuredSale = Instrument::with(['category', 'images'])
            ->where('is_for_sale', true)
            ->latest()
            ->take(4)
            ->get();

        $featuredRental = Instrument::with(['category', 'images'])
            ->where('is_for_rent', true)
            ->latest()
            ->take(4)
            ->get();

        return view('store.explore.index', compact('featuredSale', 'featuredRental'));
    }
}