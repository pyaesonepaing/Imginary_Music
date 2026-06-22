<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Instrument;
use App\Models\Rental;
use App\Models\RentalItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.rentals.index', compact('rentals'));
    }

    public function create(Request $request, Instrument $instrument)
    {
        abort_unless($instrument->is_for_rent, 404);

        $instrument->load('images', 'category');

        $qty = max(1, min((int) $request->get('qty', 1), $instrument->quantity));

        return view('customer.rentals.create', compact('instrument', 'qty'));
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'instrument_id' => ['required', 'exists:instruments,id'],
        'start_date' => ['required', 'date'],
        'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        'qty' => ['required', 'integer', 'min:1'],
        'payment_method' => ['required', 'in:cash,card,kpay,wavepay,other'],
        'payment_reference' => ['nullable', 'string', 'max:255'],
    ]);

    $instrument = Instrument::findOrFail($data['instrument_id']);
    abort_unless($instrument->is_for_rent, 404);

    $qty = (int) $data['qty'];

    if ($qty > $instrument->quantity) {
        return back()->with('error', 'Requested quantity exceeds available stock.');
    }

    $days = (new \DateTime($data['start_date']))
        ->diff(new \DateTime($data['end_date']))
        ->days + 1;

    $pricePerDay = (float) $instrument->rental_price_per_day;
    $lineTotal = $days * $pricePerDay * $qty;

    return DB::transaction(function () use ($data, $instrument, $qty, $days, $pricePerDay, $lineTotal) {
        $rental = Rental::create([
            'user_id' => auth()->id(),
            'status' => 'pending',
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'total' => $lineTotal,
        ]);

        RentalItem::create([
            'rental_id' => $rental->id,
            'instrument_id' => $instrument->id,
            'qty' => $qty,
            'daily_price' => $pricePerDay,
            'days' => $days,
            'line_total' => $lineTotal,
        ]);

        \App\Models\Payment::create([
            'payable_type' => \App\Models\Rental::class,
            'payable_id' => $rental->id,
            'amount' => $lineTotal,
            'method' => $data['payment_method'],
            'status' => $data['payment_method'] === 'cash' ? 'pending' : 'paid',
            'reference' => $data['payment_reference'] ?? null,
        ]);

        return redirect()
            ->route('customer.rentals.show', $rental)
            ->with('success', 'Rental request created successfully.');
    });
}

    public function show(Rental $rental)
    {
        abort_unless($rental->user_id === auth()->id(), 403);

        $rental->load(['items.instrument.images']);

        return view('customer.rentals.show', compact('rental'));
    }
}