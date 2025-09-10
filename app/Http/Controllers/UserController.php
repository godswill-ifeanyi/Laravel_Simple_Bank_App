<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())->latest()->get();

        return view('user.index', compact('transactions'));
    }

    public function pay_page() {
        return view('user.pay');
    }

    public function investment_page() {
        return view('user.investment');
    }

    public function transfer_page() {
        return view('user.transfer');
    }

    public function cards_page() {
        return view('user.cards');
    }

    public function settings_page() {
        return view('user.settings');
    }

    public function support_page() {
        $tickets = Ticket::latest()->get();

        return view('user.support', compact('tickets'));
    }

    

}
