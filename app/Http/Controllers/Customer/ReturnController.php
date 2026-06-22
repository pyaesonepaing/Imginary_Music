<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Rental;
use App\Models\ReturnRecord;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function index()
    {
        $returns = ReturnRecord::with('returnable')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.returns.index', compact('returns'));
    }

    public function create()
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->get();

        $rentals = Rental::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('customer.returns.create', compact('orders', 'rentals'));
    }

    public function store(Request $request, Rental $rental = null)
    {
        // Direct return request from rental detail page
        if ($rental) {
            abort_unless($rental->user_id === auth()->id(), 403);

            if (!$this->canReturnRental($rental)) {
                return back()->with('error', 'This rental cannot be returned right now.');
            }

            $alreadyRequested = ReturnRecord::where('user_id', auth()->id())
                ->where('returnable_type', Rental::class)
                ->where('returnable_id', $rental->id)
                ->whereNotIn('status', ['completed', 'rejected'])
                ->exists();

            if ($alreadyRequested) {
                return back()->with('error', 'A return request already exists for this rental.');
            }

            ReturnRecord::create([
                'user_id' => auth()->id(),
                'returnable_type' => Rental::class,
                'returnable_id' => $rental->id,
                'requested_at' => now(),
                'status' => 'requested',
                'notes' => $request->input('notes'),
            ]);

            return redirect()
                ->route('customer.returns.index')
                ->with('success', 'Return request submitted successfully.');
        }

        // Generic create page flow
        $data = $request->validate([
            'returnable_type' => ['required', 'in:order,rental'],
            'returnable_id' => ['required', 'integer'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($data['returnable_type'] === 'order') {
            $returnable = Order::where('user_id', auth()->id())
                ->findOrFail($data['returnable_id']);

            $returnableType = Order::class;
        } else {
            $returnable = Rental::where('user_id', auth()->id())
                ->findOrFail($data['returnable_id']);

            if (!$this->canReturnRental($returnable)) {
                return back()
                    ->with('error', 'This rental cannot be returned right now.')
                    ->withInput();
            }

            $returnableType = Rental::class;
        }

        $alreadyRequested = ReturnRecord::where('user_id', auth()->id())
            ->where('returnable_type', $returnableType)
            ->where('returnable_id', $returnable->id)
            ->whereNotIn('status', ['completed', 'rejected'])
            ->exists();

        if ($alreadyRequested) {
            return back()
                ->with('error', 'A return request already exists for this item.')
                ->withInput();
        }

        ReturnRecord::create([
            'user_id' => auth()->id(),
            'returnable_type' => $returnableType,
            'returnable_id' => $returnable->id,
            'requested_at' => now(),
            'status' => 'requested',
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()
            ->route('customer.returns.index')
            ->with('success', 'Return request submitted.');
    }

    public function show(ReturnRecord $returnRecord)
    {
        abort_unless($returnRecord->user_id === auth()->id(), 403);

        $returnRecord->load('returnable');

        return view('customer.returns.show', compact('returnRecord'));
    }

    private function canReturnRental(Rental $rental): bool
    {
        // return in_array($rental->status, ['active', 'approved', 'returned']) === false
        //     ? false
        //     : $rental->status === 'active';
        return $rental->status === 'active';
    }
}