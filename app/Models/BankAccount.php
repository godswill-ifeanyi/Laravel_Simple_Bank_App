<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $fillable = [
        'user_id',
        'account_number',
        'account_type',
        'rounting_number',
        'balance',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
