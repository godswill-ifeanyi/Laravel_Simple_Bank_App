<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BankAccount;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Helpers\ActivityLogger;

class TransactionController extends Controller
{
    public function index() {
        $users = User::where('is_admin', '!=', 1)->latest()->get();

        return view('admin.transactions', compact('users'));
    }

    public function store(Request $request) {
        $request->validate([
            'user_id'     => 'required|integer',
            'amount'      => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'method'    => 'required|string|max:255',
            'subject'    => 'required|string|max:255',
            'message'    => 'required|string',
        ]);

        $transaction = Transaction::create([
            'transaction_id' => uniqid(),
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'method' => $request->method,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'success',
        ]);

        $bank_account = BankAccount::where('user_id', $transaction->user_id)->first();
        if ($transaction->method == "credit") {
            $bank_account->increment('balance', $transaction->amount);
        }
        else if ($transaction->method == "debit") {
            $bank_account->decrement('balance', $transaction->amount);
        }
        $bank_account->save();

        ActivityLogger::log('Transaction Created', "Transaction #{$transaction->id} created by {$transaction->user->email}");


        return redirect('/admin')->with('success', 'Transaction added successfully!');
    }

    public function edit($id) {
        $transaction = Transaction::find($id);
        $users = User::where('is_admin', '!=', 1)->latest()->get();

        return view('admin.edit-transaction', compact('transaction', 'users'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'user_id'     => 'required|integer',
            'amount'      => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'method'    => 'required|string|max:255',
            'subject'    => 'required|string|max:255',
            'message'    => 'required|string',
        ]);

        $transaction = Transaction::find($id);
        $transaction->user_id = $request->user_id;
        $transaction->amount = $request->amount;
        $transaction->method = $request->method;
        $transaction->subject = $request->subject;
        $transaction->message = $request->message;
        $transaction->save();

        $bank_account = BankAccount::where('user_id', $transaction->user_id)->first();
        if ($transaction->method == "credit") {
            $bank_account->increment('balance', $transaction->amount);
        }
        else if ($transaction->method == "debit") {
            $bank_account->decrement('balance', $transaction->amount);
        }
        $bank_account->save();

        return redirect('/admin')->with(['message' => 'Transaction update successful!']);
    }

    public function delete($id) {
        $transaction = Transaction::find($id);
        $transaction->delete();

        return back()->with('success', 'Transaction deleted successfully!');
    }
}
