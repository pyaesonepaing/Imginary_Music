<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Instrument;
use App\Models\InstrumentImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class InstrumentController extends Controller
{
    public function index()
    {
        $vendorId = auth()->user()->vendorProfile->id ?? null;

        $instruments = Instrument::with(['category', 'images'])
            ->where('vendor_id', $vendorId)
            ->latest()
            ->paginate(10);

        return view('vendor.instruments.index', compact('instruments'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('vendor.instruments.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $vendorId = auth()->user()->vendorProfile->id ?? null;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'colors' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'rental_price_per_day' => ['nullable', 'numeric', 'min:0'],
            'is_for_sale' => ['nullable', 'boolean'],
            'is_for_rent' => ['nullable', 'boolean'],
            'status' => ['required', 'in:available,inactive,sold,rented'],
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $validated['vendor_id'] = $vendorId;
        $validated['is_for_sale'] = $request->boolean('is_for_sale');
        $validated['is_for_rent'] = $request->boolean('is_for_rent');

        if (!$validated['is_for_sale'] && !$validated['is_for_rent']) {
            return back()
                ->withErrors(['is_for_sale' => 'Select sale or rent at least once.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $validated) {
            $instrument = Instrument::create($validated);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('instruments', 'public');

                    InstrumentImage::create([
                        'instrument_id' => $instrument->id,
                        'path' => $path,
                    ]);
                }
            }
        });

        return redirect()
            ->route('vendor.instruments.index')
            ->with('success', 'Instrument created successfully.');
    }

    public function show(Instrument $instrument)
    {
        $vendorId = auth()->user()->vendorProfile->id ?? null;

        abort_if($instrument->vendor_id != $vendorId, 403);

        $instrument->load(['category', 'images']);

        return view('vendor.instruments.show', compact('instrument'));
    }

    public function edit(Instrument $instrument)
    {
        $vendorId = auth()->user()->vendorProfile->id ?? null;

        abort_if($instrument->vendor_id != $vendorId, 403);

        $instrument->load('images');
        $categories = Category::orderBy('name')->get();

        return view('vendor.instruments.edit', compact('instrument', 'categories'));
    }

    public function update(Request $request, Instrument $instrument)
    {
        $vendorId = auth()->user()->vendorProfile->id ?? null;

        abort_if($instrument->vendor_id != $vendorId, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'colors' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'rental_price_per_day' => ['nullable', 'numeric', 'min:0'],
            'is_for_sale' => ['nullable', 'boolean'],
            'is_for_rent' => ['nullable', 'boolean'],
            'status' => ['required', 'in:available,inactive,sold,rented'],
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_for_sale'] = $request->boolean('is_for_sale');
        $validated['is_for_rent'] = $request->boolean('is_for_rent');

        if (!$validated['is_for_sale'] && !$validated['is_for_rent']) {
            return back()
                ->withErrors(['is_for_sale' => 'Select sale or rent at least once.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $instrument, $validated) {
            $instrument->update($validated);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('instruments', 'public');

                    InstrumentImage::create([
                        'instrument_id' => $instrument->id,
                        'path' => $path,
                    ]);
                }
            }
        });

        return redirect()
            ->route('vendor.instruments.index')
            ->with('success', 'Instrument updated successfully.');
    }

    public function destroy(Instrument $instrument)
    {
        $vendorId = auth()->user()->vendorProfile->id ?? null;

        abort_if($instrument->vendor_id != $vendorId, 403);

        DB::transaction(function () use ($instrument) {
            foreach ($instrument->images as $image) {
                if ($image->path && Storage::disk('public')->exists($image->path)) {
                    Storage::disk('public')->delete($image->path);
                }

                $image->delete();
            }

            $instrument->delete();
        });

        return redirect()
            ->route('vendor.instruments.index')
            ->with('success', 'Instrument deleted successfully.');
    }

    public function destroyImage(Request $request, InstrumentImage $image)
{
    $vendorId = auth()->user()->vendorProfile->id ?? null;

    abort_if($image->instrument->vendor_id != $vendorId, 403);

    if ($image->path && Storage::disk('public')->exists($image->path)) {
        Storage::disk('public')->delete($image->path);
    }

    $image->delete();

    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Image removed successfully.',
        ]);
    }

    return back()->with('success', 'Image removed successfully.');
}
}