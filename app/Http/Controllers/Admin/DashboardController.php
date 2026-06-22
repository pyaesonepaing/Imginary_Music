<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Instrument;
use App\Models\Order;
use App\Models\Rental;
use App\Models\User;
use App\Models\VendorProfile;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalVendors' => VendorProfile::count(),
            'totalCategories' => Category::count(),
            'totalInstruments' => Instrument::count(),
            'totalRentals' => Rental::count(),
            'totalOrders' => Order::count(),
        ]);
    }
}