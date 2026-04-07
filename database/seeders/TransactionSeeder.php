<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\Customer;
use App\Models\User;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $customer = Customer::first();
        
        // Create sample transactions for current year
        for ($month = 1; $month <= 12; $month++) {
            $transactionCount = rand(2, 8); // 2-8 transactions per month
            
            for ($i = 0; $i < $transactionCount; $i++) {
                $day = rand(1, 28); // Avoid month-end issues
                $grandTotal = rand(50000, 500000); // Random amount between 50k-500k
                
                $transaction = [
                    'code' => 'TRX-' . date('Ym', strtotime("2025-{$month}-{$day}")) . '-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                    'type' => 'sale',
                    'total_amount' => $grandTotal,
                    'discount' => rand(0, 50000),
                    'tax' => $grandTotal * 0.11, // 11% tax
                    'grand_total' => $grandTotal + ($grandTotal * 0.11),
                    'paid_amount' => $grandTotal + ($grandTotal * 0.11),
                    'change_amount' => 0,
                    'payment_status' => 'paid',
                    'payment_method' => ['cash', 'transfer', 'card'][array_rand(['cash', 'transfer', 'card'])],
                    'notes' => 'Sample transaction',
                    'customer_id' => $customer ? $customer->id : null,
                    'user_id' => $user->id,
                    'created_at' => date('Y-m-d H:i:s', strtotime("2025-{$month}-{$day} " . rand(8, 18) . ":" . rand(0, 59))),
                    'updated_at' => date('Y-m-d H:i:s', strtotime("2025-{$month}-{$day} " . rand(8, 18) . ":" . rand(0, 59))),
                ];
                
                Transaction::firstOrCreate(['code' => $transaction['code']], $transaction);
            }
        }
    }
}
