<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = User::role('vendor')
            ->with('vendorProfile')
            ->latest()
            ->paginate(12);

        return view('admin.vendors.index', compact('vendors'));
    }
}