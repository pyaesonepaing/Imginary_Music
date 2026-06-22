<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index(Request $request)
{
    $rentals = Rental::with('user')
        ->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        })
        ->when($request->start_date, function ($query, $startDate) {
            $query->whereDate('start_date', '>=', $startDate);
        })
        ->when($request->end_date, function ($query, $endDate) {
            $query->whereDate('end_date', '<=', $endDate);
        })
        ->when($request->status, function ($query, $status) {
            $query->where('status', $status);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin.rentals.index', compact('rentals'));
}

    public function show(Rental $rental)
    {
        $rental->load([
            'user',
            'items.instrument',
            'payment',
        ]);

        return view('admin.rentals.show', compact('rental'));
    }

    public function updateStatus(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,active,returned,cancelled'],
        ]);

        $rental->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.rentals.show', $rental)
            ->with('success', 'Rental status updated successfully.');
    }
}