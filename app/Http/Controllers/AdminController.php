<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index() {
        $total_users = \App\Models\User::count();
        $total_transactions = \App\Models\Transaction::count();

        $activities = Activity::with('user')->latest();

        return view('admin.index', compact('total_users','total_transactions', 'activities'));
    }
}
