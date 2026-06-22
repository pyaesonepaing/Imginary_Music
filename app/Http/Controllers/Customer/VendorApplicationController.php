<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\VendorProfile;
use Illuminate\Http\Request;

class VendorApplicationController extends Controller
{
    public function create()
    {
        $vendorProfile = auth()->user()->vendorProfile;

        return view('customer.vendor-application.create', compact('vendorProfile'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->hasRole('vendor')) {
            return back()->with('error', 'You are already a vendor.');
        }

        if ($user->vendorProfile && $user->vendorProfile->status === 'pending') {
            return back()->with('error', 'Your vendor application is already pending.');
        }

        $data = $request->validate([
            'shop_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
        ]);

        if ($user->vendorProfile) {
            $user->vendorProfile->update([
                'shop_name' => $data['shop_name'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'status' => 'pending',
            ]);
        } else {
            VendorProfile::create([
                'user_id' => $user->id,
                'shop_name' => $data['shop_name'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'status' => 'pending',
            ]);
        }

        return redirect()
            ->route('vendor.apply.create')
            ->with('success', 'Vendor application submitted successfully.');
    }
}