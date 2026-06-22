<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user()->load('loyaltyAccount');
        return view('customer.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'first_name'     => ['required','string','max:80'],
            'last_name'      => ['required','string','max:80'],
            'username'       => ['required','string','max:60','unique:users,username,'.$user->id],
            'email'          => ['required','email','max:255','unique:users,email,'.$user->id],
            'phone'          => ['nullable','string','max:30'],
            'region'         => ['nullable','string','max:80'],
            'address'        => ['nullable','string','max:500'],
            'date_of_birth'  => ['nullable','date'],
            'profile_image'  => ['nullable','image','max:2048'],
        ]);

        // Upload image
        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('profiles', 'public');
            $data['profile_image'] = $path;
        }

        // If email changed -> require re-verify (optional)
        if ($data['email'] !== $user->email) {
            $data['email_verified_at'] = null;
        }

        $user->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }
}