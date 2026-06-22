<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Rental;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('customer.dashboard', [
            'myOrders' => Order::where('user_id', $user->id)->count(),
            'myRentals' => Rental::where('user_id', $user->id)->count(),
        ]);
    }
}