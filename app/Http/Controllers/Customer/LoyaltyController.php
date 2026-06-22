<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyAccount;

class LoyaltyController extends Controller
{
    public function index()
{
    $user = auth()->user();

    $account = $user->loyaltyAccount()->firstOrCreate(
        ['user_id' => $user->id],
        ['balance_points' => 0]
    );

    $transactions = $account->transactions()->latest()->get();

    return view('customer.loyalty.index', compact('account', 'transactions'));
}
}