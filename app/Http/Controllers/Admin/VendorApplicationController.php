<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorProfile;
use Illuminate\Http\Request;

class VendorApplicationController extends Controller
{
    public function index()
    {
        $applications = VendorProfile::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.vendor-applications.index', compact('applications'));
    }

    public function show(VendorProfile $vendorProfile)
    {
        $vendorProfile->load('user');

        return view('admin.vendor-applications.show', compact('vendorProfile'));
    }

    public function approve(VendorProfile $vendorProfile)
    {
        $vendorProfile->update([
            'status' => 'approved',
        ]);

        if (!$vendorProfile->user->hasRole('vendor')) {
            $vendorProfile->user->assignRole('vendor');
        }

        return redirect()
            ->route('admin.vendor-applications.index')
            ->with('success', 'Vendor application approved successfully.');
    }

    public function reject(VendorProfile $vendorProfile)
    {
        $vendorProfile->update([
            'status' => 'rejected',
        ]);

        return redirect()
            ->route('admin.vendor-applications.index')
            ->with('success', 'Vendor application rejected.');
    }
}