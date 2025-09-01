<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use App\Helpers\ActivityLogger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function show_register()
    {
        return view('auth.register');
    }

    public function show_login()
    {
        return view('auth.login');
    }

    public function register(Request $request) {
        $request->validate([
            'firstname'     => 'required|string|max:255',
            'lastname'      => 'required|string|max:255',
            'phone'    => 'required|string|max:20',
            'email'    => 'required|string|email|max:255|unique:users',
            'account_type' => 'required|string|in:checking,savings,both',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'firstname'     => $request->firstname,
            'lastname'      => $request->lastname,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'account_type' => $request->account_type,
            'password' => Hash::make($request->password),
        ]);

        BankAccount::create([
            'user_id' => $user->id,
            'account_number' => rand(1000000000000000, 9999999999999999),
            'account_type' => $request->account_type,
            'rounting_number' => rand(100000000, 999999999),
            'balance' => 0.00,
        ]);

        Auth::login($user);

        ActivityLogger::log('User Registered', 'New user ' . $user->email . ' registered.');    

        return redirect('/user')->with(['message' => 'Registration successful!', 'user' => $user]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            Auth::user()->update(['last_login_at' => now()]);

            if (Auth::user()->is_admin) {
                return redirect('/admin')->with(['message' => 'Login successful!', 'admin' => Auth::user()]);
            }

            return redirect('/user')->with(['message' => 'Login successful!', 'user' => Auth::user()]);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with(['message' => 'Logged out successfully!']);
    }

}
