<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MotherBusiness;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            // User validations
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',

            // Mother Business validations
            'business_name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:255',
            'business_type' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'business_email' => 'required|string|email|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            // Create Mother Business
            $mother = MotherBusiness::create([
                'name' => $request->business_name,
                'registration_number' => $request->registration_number,
                'business_type' => $request->business_type,
                'owner_name' => $request->owner_name,
                'contact_person' => $request->contact_person,
                'email' => $request->business_email,
                'phone' => $request->phone,
                'address' => $request->address,
                'status' => 'active',
            ]);

            // Create User (Business Admin)
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'business_admin',
                'mother_business_id' => $mother->id,
            ]);

            DB::commit();

            Auth::login($user);

            return redirect()->route('dashboard')->with('success', 'Registration successful! Mother Business created.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Registration failed: ' . $e->getMessage()])->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
