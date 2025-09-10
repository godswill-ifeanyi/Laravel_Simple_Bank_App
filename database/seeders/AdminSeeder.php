<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BankAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'firstname' => 'Admin',
            'lastname' => 'User',
            'email' => 'admin@gmail.com',
            'phone' => '1234567890',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
        ]);
        BankAccount::create([
            'user_id' => $user->id,
            'account_number' => rand(1000000000000000, 9999999999999999),
            'account_type' => 'savings',
            'routing_number' => rand(100000000, 999999999),
            'balance' => 0.00,
        ]);
    }
}
