<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ticket;
use App\Models\Activity;
use App\Models\BankAccount;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Helpers\ActivityLogger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index() {
        $users = User::where('is_admin', '!=', 1)->latest()->get();
        $transactions = Transaction::with('user')->latest()->get();

        $activities = Activity::with('user')->latest()->take(7)->get();
        $tickets = Ticket::with('user')->latest()->get();

        return view('admin.index', compact('users','transactions', 'activities', 'tickets'));
    }

    public function update_profile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'firstname'     => 'required|string|max:255',
            'lastname'      => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'oldpassword' => 'nullable|required_with:password|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // If user entered new password, verify old password first
        if (!empty($validated['password'])) {
            if (!Hash::check($validated['oldpassword'], $user->password)) {
                return back()->withErrors(['oldpassword' => 'The old password is incorrect.']);
            }

            $user->password = Hash::make($validated['password']);
        }

        // Update details
        $user->firstname  = $validated['firstname'];
        $user->lastname = $validated['lastname'];
        $user->email = $validated['email'];

        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    // Show user form and add user
    public function create_user() {
        return view('admin.users');
    }

    public function store_user(Request $request) {
        $request->validate([
            'firstname'     => 'required|string|max:255',
            'lastname'      => 'required|string|max:255',
            'phone'    => 'nullable|string|max:20',
            'email'    => 'required|string|email|max:255|unique:users',
            'account_type' => 'required|string|in:checking,savings,both',
            'password' => 'required|string|min:8|confirmed',
            'balance'    => 'nullable|integer',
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
            'routing_number' => rand(100000000, 999999999),
            'balance' => $request->balance,
        ]);

        ActivityLogger::log('User Registered', 'New user ' . $user->email . ' registered.');

        return redirect('/admin')->with(['message' => 'Registration successful!']);
    }
}
