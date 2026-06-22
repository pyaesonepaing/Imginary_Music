<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => ['required','string','max:80'],
            'last_name'  => ['required','string','max:80'],
            'username'   => ['required','string','max:60','unique:users,username'],
            'email'      => ['required','string','email','max:255','unique:users,email'],
            'phone'      => ['nullable','string','max:30'],
            'region'     => ['nullable','string','max:80'],
            'address'    => ['nullable','string'],
            'date_of_birth' => ['nullable','date'],

            // profile_image optional (only if you include it in the form)
            'profile_image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],

            'password' => ['required','confirmed', Rules\Password::defaults()],
        ]);

        $profilePath = null;
        if ($request->hasFile('profile_image')) {
            $profilePath = $request->file('profile_image')->store('profiles', 'public');
        }

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'username'   => $request->username,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'region'     => $request->region,
            'address'    => $request->address,
            'date_of_birth' => $request->date_of_birth,
            'profile_image' => $profilePath,
            'password'   => Hash::make($request->password),
        ]);

        event(new Registered($user));

        auth()->login($user);

        return redirect()->route('dashboard');
    }
}
