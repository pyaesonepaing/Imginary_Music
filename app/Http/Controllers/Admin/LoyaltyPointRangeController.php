<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyPointRange;
use Illuminate\Http\Request;

class LoyaltyPointRangeController extends Controller
{
    public function index()
    {
        $ranges = LoyaltyPointRange::latest()->paginate(10);

        return view('admin.loyalty-ranges.index', compact('ranges'));
    }

    public function create()
    {
        return view('admin.loyalty-ranges.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'action_type' => ['required', 'in:purchase,rental'],
            'min_amount' => ['required', 'numeric', 'min:0'],
            'max_amount' => ['nullable', 'numeric', 'gte:min_amount'],
            'points_awarded' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        LoyaltyPointRange::create($validated);

        return redirect()
            ->route('admin.loyalty_ranges.index')
            ->with('success', 'Loyalty range created successfully.');
    }

    public function show(LoyaltyPointRange $loyalty_range)
    {
        return view('admin.loyalty-ranges.show', [
            'range' => $loyalty_range,
        ]);
    }

    public function edit(LoyaltyPointRange $loyalty_range)
    {
        return view('admin.loyalty-ranges.edit', [
            'range' => $loyalty_range,
        ]);
    }

    public function update(Request $request, LoyaltyPointRange $loyalty_range)
    {
        $validated = $request->validate([
            'action_type' => ['required', 'in:purchase,rental'],
            'min_amount' => ['required', 'numeric', 'min:0'],
            'max_amount' => ['nullable', 'numeric', 'gte:min_amount'],
            'points_awarded' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $loyalty_range->update($validated);

        return redirect()
            ->route('admin.loyalty_ranges.index')
            ->with('success', 'Loyalty range updated successfully.');
    }

    public function destroy(LoyaltyPointRange $loyalty_range)
    {
        $loyalty_range->delete();

        return redirect()
            ->route('admin.loyalty_ranges.index')
            ->with('success', 'Loyalty range deleted successfully.');
    }
}