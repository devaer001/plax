<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Bank;
use App\Models\Branch;
use App\Models\Account;
use App\Models\Card;
use App\Models\Transaction;
use App\Models\Beneficiary;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BankingSystemSeeder extends Seeder
{
    public function run()
    {
        // Create Bank
        $bank = Bank::create([
            'name' => 'VaultBank',
            'code' => 'VAULT',
            'swift_code' => 'VAULTUS33',
            'address' => '123 Financial District, New York, NY 10004',
            'phone' => '+1 (800) 123-4567',
            'email' => 'support@vaultbank.com',
            'website' => 'https://vaultbank.com',
            'logo' => '/images/logo.png',
            'is_active' => true
        ]);

        // Create Branches
        $branches = [
            [
                'name' => 'VaultBank - Headquarters',
                'code' => 'HQ001',
                'address' => '123 Financial District',
                'city' => 'New York',
                'state' => 'NY',
                'phone' => '+1 (212) 555-0100',
                'is_headquarters' => true
            ],
            [
                'name' => 'VaultBank - Midtown',
                'code' => 'MT002',
                'address' => '456 Madison Avenue',
                'city' => 'New York',
                'state' => 'NY',
                'phone' => '+1 (212) 555-0200',
                'is_headquarters' => false
            ],
            [
                'name' => 'VaultBank - Financial Center',
                'code' => 'SF003',
                'address' => '789 Market Street',
                'city' => 'San Francisco',
                'state' => 'CA',
                'phone' => '+1 (415) 555-0300',
                'is_headquarters' => false
            ]
        ];

        foreach ($branches as $branchData) {
            $branchData['bank_id'] = $bank->id;
            $branchData['email'] = 'branch@vaultbank.com';
            $branchData['country'] = 'US';
            $branchData['is_active'] = true;
            Branch::create($branchData);
        }

        // Create Users
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => Hash::make('password'),
                'phone' => '+1 (555) 123-4567',
                'date_of_birth' => '1985-06-15',
                'gender' => 'male',
                'address' => '123 Park Avenue',
                'city' => 'New York',
                'state' => 'NY',
                'zip_code' => '10022',
                'country' => 'US',
                'kyc_status' => 'verified'
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => Hash::make('password'),
                'phone' => '+1 (555) 987-6543',
                'date_of_birth' => '1990-03-22',
                'gender' => 'female',
                'address' => '456 Oak Avenue',
                'city' => 'San Francisco',
                'state' => 'CA',
                'zip_code' => '94105',
                'country' => 'US',
                'kyc_status' => 'verified'
            ]
        ];

        foreach ($users as $userData) {
            $user = User::create($userData);
            
            // Create branch for user
            $branch = Branch::inRandomOrder()->first();

            // Create Checking Account
            $checking = Account::create([
                'user_id' => $user->id,
                'branch_id' => $branch->id,
                'account_name' => $user->name,
                'account_type' => 'checking',
                'balance' => rand(5000, 15000) + rand(0, 99) / 100,
                'currency' => 'USD',
                'interest_rate' => 0.01,
                'features' => ['online_banking', 'mobile_banking', 'debit_card', 'checks'],
                'limits' => [
                    'daily_withdrawal' => 1000,
                    'daily_transfer' => 5000,
                    'pos_limit' => 5000
                ]
            ]);

            // Create Savings Account
            $savings = Account::create([
                'user_id' => $user->id,
                'branch_id' => $branch->id,
                'account_name' => $user->name,
                'account_type' => 'savings',
                'balance' => rand(10000, 50000) + rand(0, 99) / 100,
                'currency' => 'USD',
                'interest_rate' => 4.5,
                'features' => ['online_banking', 'mobile_banking', 'interest_bearing'],
                'limits' => [
                    'withdrawal_limit' => 6,
                    'daily_transfer' => 10000
                ]
            ]);

            // Create Debit Card for Checking
            $card = Card::create([
                'user_id' => $user->id,
                'account_id' => $checking->id,
                'card_holder_name' => strtoupper($user->name),
                'card_type' => 'debit',
                'card_brand' => 'visa',
                'expiry_date' => now()->addYears(3),
                'issued_date' => now(),
                'is_contactless' => true,
                'is_international' => true,
                'limits' => [
                    'pos_daily' => 5000,
                    'atm_daily' => 1000,
                    'online_daily' => 3000
                ]
            ]);

            // Create Credit Card
            $credit = Card::create([
                'user_id' => $user->id,
                'account_id' => $savings->id,
                'card_holder_name' => strtoupper($user->name),
                'card_type' => 'credit',
                'card_brand' => 'mastercard',
                'credit_limit' => 10000,
                'available_credit' => 7500,
                'interest_rate' => 18.99,
                'cashback_rate' => 1.5,
                'rewards' => ['cashback' => 1.5, 'travel' => 2.0],
                'expiry_date' => now()->addYears(3),
                'issued_date' => now(),
                'is_contactless' => true,
                'is_international' => true,
                'limits' => [
                    'pos_daily' => 8000,
                    'cash_advance' => 2000
                ]
            ]);

            // Create Transactions
            $descriptions = [
                'debit' => [
                    'Whole Foods Market',
                    'Starbucks',
                    'Uber Ride',
                    'Netflix Subscription',
                    'Amazon Purchase',
                    'Shell Gas Station',
                    'Walmart',
                    'Target',
                    'Restaurant Dinner',
                    'Pharmacy'
                ],
                'credit' => [
                    'Salary Deposit',
                    'Transfer from Savings',
                    'Refund - Amazon',
                    'Interest Payment',
                    'Cashback Reward'
                ]
            ];

            // Create 30 days of transactions
            for ($i = 30; $i >= 0; $i--) {
                $date = now()->subDays($i);
                
                // Random number of transactions per day (1-4)
                $transactionCount = rand(1, 4);
                
                for ($j = 0; $j < $transactionCount; $j++) {
                    $type = rand(1, 10) > 7 ? 'credit' : 'debit'; // 30% credit, 70% debit
                    $account = rand(1, 10) > 5 ? $checking : $savings;
                    
                    $amount = $type == 'credit' 
                        ? rand(100, 3000) + rand(0, 99) / 100
                        : rand(5, 200) + rand(0, 99) / 100;
                    
                    $description = $type == 'credit' 
                        ? $descriptions['credit'][array_rand($descriptions['credit'])]
                        : $descriptions['debit'][array_rand($descriptions['debit'])];
                    
                    // Random time within the day
                    $timestamp = $date->copy()->addHours(rand(8, 22))->addMinutes(rand(0, 59));
                    
                    Transaction::create([
                        'transaction_reference' => 'TXN' . strtoupper(Str::random(12)),
                        'user_id' => $user->id,
                        'account_id' => $account->id,
                        'card_id' => rand(1, 10) > 5 ? $card->id : null,
                        'transaction_type' => $type == 'credit' ? 'deposit' : 'purchase',
                        'direction' => $type == 'credit' ? 'inbound' : 'outbound',
                        'status' => 'completed',
                        'amount' => $amount,
                        'fee' => 0,
                        'balance_before' => $account->balance,
                        'balance_after' => $type == 'credit' 
                            ? $account->balance + $amount 
                            : $account->balance - $amount,
                        'currency' => 'USD',
                        'description' => $description,
                        'category' => $type == 'credit' ? 'Income' : 'Shopping',
                        'merchant_name' => $type == 'debit' ? explode(' ', $description)[0] : null,
                        'merchant_category' => 'retail',
                        'location' => 'New York, NY',
                        'ip_address' => '192.168.1.' . rand(1, 255),
                        'posted_at' => $timestamp,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp
                    ]);
                    
                    // Update account balance
                    if ($type == 'credit') {
                        $account->increment('balance', $amount);
                    } else {
                        $account->decrement('balance', $amount);
                    }
                    $account->update(['available_balance' => $account->balance]);
                }
            }

            // Create Beneficiaries
            $beneficiaries = [
                [
                    'name' => 'Alice Johnson',
                    'account_number' => '1234-5678-9012-3456',
                    'bank_name' => 'Chase Bank',
                    'routing_number' => '021000021',
                    'beneficiary_type' => 'individual',
                    'transfer_type' => 'domestic',
                    'is_favorite' => true
                ],
                [
                    'name' => 'Bob Wilson',
                    'account_number' => '9876-5432-1098-7654',
                    'bank_name' => 'Bank of America',
                    'routing_number' => '026009593',
                    'beneficiary_type' => 'individual',
                    'transfer_type' => 'domestic',
                    'is_favorite' => false
                ]
            ];

            foreach ($beneficiaries as $beneficiaryData) {
                $beneficiaryData['user_id'] = $user->id;
                $beneficiaryData['is_active'] = true;
                Beneficiary::create($beneficiaryData);
            }
        }
    }
}