<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Instrument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\InstrumentImage;
use Illuminate\Http\JsonResponse;

class InstrumentController extends Controller
{
    public function index()
    {
        $instruments = Instrument::with(['category.parent'])
            ->latest()
            ->paginate(10);

        return view('admin.instruments.index', compact('instruments'));
    }

    public function create()
    {
        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->get();

        return view('admin.instruments.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'colors' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_for_sale' => ['nullable'],
            'is_for_rent' => ['nullable'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'rental_price_per_day' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,rented,sold,maintenance,inactive'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:2048'],
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $data['is_for_sale'] = $request->boolean('is_for_sale');
        $data['is_for_rent'] = $request->boolean('is_for_rent');
        $data['colors'] = $request->filled('colors_array')
            ? implode(', ', $request->colors_array)
            : null;

        return DB::transaction(function () use ($request, $data) {
            $instrument = Instrument::create($data);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img) {
                    $path = $img->store('instruments', 'public');
                    $instrument->images()->create(['path' => $path]);
                }
            }

            return redirect()
                ->route('admin.instruments.index')
                ->with('success', 'Instrument created.');
        });
    }

    public function edit($id)
    {
        $instrument = Instrument::with(['images', 'category.parent'])->findOrFail($id);

        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->get();

        return view('admin.instruments.edit', compact('instrument', 'categories'));
    }

    public function update(Request $request, Instrument $instrument)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'colors' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_for_sale' => ['nullable'],
            'is_for_rent' => ['nullable'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'rental_price_per_day' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,rented,sold,maintenance,inactive'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:2048'],
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $data['is_for_sale'] = $request->boolean('is_for_sale');
        $data['is_for_rent'] = $request->boolean('is_for_rent');
        $data['colors'] = $request->filled('colors_array')
            ? implode(', ', $request->colors_array)
            : null;

        return DB::transaction(function () use ($request, $instrument, $data) {
            $instrument->update($data);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img) {
                    $path = $img->store('instruments', 'public');
                    $instrument->images()->create(['path' => $path]);
                }
            }

            return redirect()
                ->route('admin.instruments.index')
                ->with('success', 'Instrument updated.');
        });
    }

    public function destroy(Instrument $instrument)
    {
        $instrument->load('images');

        foreach ($instrument->images as $img) {
            Storage::disk('public')->delete($img->path);
        }

        $instrument->delete();

        return redirect()
            ->route('admin.instruments.index')
            ->with('success', 'Instrument deleted.');
    }

    public function show(Instrument $instrument)
    {
        $instrument->load(['images', 'category', 'vendor']);

        return view('admin.instruments.show', compact('instrument'));
    }

    public function destroyImage(Request $request, InstrumentImage $image)
{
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