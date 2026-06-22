<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $vendor = $user->vendorProfile;

        return view('vendor.profile.edit', compact('user', 'vendor'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $vendor = $user->vendorProfile;

        $validated = $request->validate([
            // user fields
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'region' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // vendor fields
            'shop_name' => ['required', 'string', 'max:255'],
        ]);

        // update user
        $user->first_name = $validated['first_name'];
        $user->last_name = $validated['last_name'];
        $user->username = $validated['username'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->region = $validated['region'] ?? null;
        $user->address = $validated['address'] ?? null;

        if ($request->hasFile('profile_image')) {
            if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
                Storage::disk('public')->delete($user->profile_image);
            }

            $user->profile_image = $request->file('profile_image')->store('profiles', 'public');
        }

        $user->save();

        // update vendor profile
        $vendor->shop_name = $validated['shop_name'];
        $vendor->save();

        return redirect()
            ->route('vendor.profile.edit')
            ->with('success', 'Profile updated successfully.');
    }
}