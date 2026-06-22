<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReturnRecord;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function index()
    {
        $returns = ReturnRecord::with(['user'])
            ->latest()
            ->paginate(10);

        return view('admin.returns.index', compact('returns'));
    }

    public function show(ReturnRecord $return)
    {
        $return->load(['user', 'returnable']);

        return view('admin.returns.show', [
            'returnRecord' => $return,
        ]);
    }

    public function updateStatus(Request $request, ReturnRecord $return)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:requested,approved,in_transit,received,inspected,completed,rejected'],
            'condition' => ['nullable', 'in:new,good,used,damaged,missing_parts'],
            'notes' => ['nullable', 'string'],
        ]);

        $data = [
            'status' => $validated['status'],
            'condition' => $validated['condition'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ];

        if ($validated['status'] === 'received' && !$return->received_at) {
            $data['received_at'] = now();
        }

        if ($validated['status'] === 'inspected' && !$return->inspected_at) {
            $data['inspected_at'] = now();
        }

        $return->update($data);

        return redirect()
            ->route('admin.returns.show', $return)
            ->with('success', 'Return updated successfully.');
    }
}