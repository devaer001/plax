@extends('layouts.app')

@section('title', 'Dashboard - VaultBank')

@section('content')
<div class="2xl:flex 2xl:space-x-[48px]">
    <!-- Main Content -->
    <section class="mb-6 2xl:mb-0 2xl:flex-1">
        <!-- Account Summary Cards -->
        <div class="mb-[24px] w-full">
            <div class="grid grid-cols-1 gap-[24px] lg:grid-cols-3">
                <!-- Total Balance Card -->
                <div class="rounded-lg bg-white p-5">
                    <div class="mb-5 flex items-center justify-between">
                        <div class="flex items-center space-x-[7px]">
                            <span class="text-lg font-semibold text-bgray-900">Total Balance</span>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-3xl font-bold text-bgray-900">
                                ${{ number_format($totalBalance, 2) }}
                            </p>
                            <p class="text-sm text-bgray-600">Across {{ $accounts->count() }} accounts</p>
                        </div>
                    </div>
                </div>
                
                <!-- Monthly Spending Card -->
                <div class="rounded-lg bg-white p-5">
                    <div class="mb-5 flex items-center justify-between">
                        <div class="flex items-center space-x-[7px]">
                            <span class="text-lg font-semibold text-bgray-900">Monthly Spending</span>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-3xl font-bold text-bgray-900">
                                ${{ number_format($monthlySpending, 2) }}
                            </p>
                            <p class="text-sm text-bgray-600">This month</p>
                        </div>
                    </div>
                </div>
                
                <!-- Monthly Income Card -->
                <div class="rounded-lg bg-white p-5">
                    <div class="mb-5 flex items-center justify-between">
                        <div class="flex items-center space-x-[7px]">
                            <span class="text-lg font-semibold text-bgray-900">Monthly Income</span>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-3xl font-bold text-bgray-900">
                                ${{ number_format($monthlyIncome, 2) }}
                            </p>
                            <p class="text-sm text-bgray-600">This month</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Transactions -->
        <div class="w-full rounded-lg bg-white px-[24px] py-[20px]">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-xl font-bold text-bgray-900">Recent Transactions</h3>
                <a href="{{ route('transactions') }}" class="text-success-300 hover:underline">View All</a>
            </div>
            
            <div class="table-content w-full overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-bgray-300">
                            <th class="text-left py-3 text-bgray-600">Description</th>
                            <th class="text-left py-3 text-bgray-600">Date</th>
                            <th class="text-right py-3 text-bgray-600">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $transaction)
                        <tr class="border-b border-bgray-300">
                            <td class="py-4">
                                <p class="font-medium text-bgray-900">{{ $transaction->description }}</p>
                            </td>
                            <td class="py-4">
                                <p class="text-bgray-600">{{ $transaction->created_at->format('M d, Y') }}</p>
                            </td>
                            <td class="py-4 text-right">
                                <p class="font-semibold {{ $transaction->type == 'credit' ? 'text-success-300' : 'text-bgray-900' }}">
                                    {{ $transaction->type == 'credit' ? '+' : '-' }} ${{ number_format($transaction->amount, 2) }}
                                </p>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-bgray-500">
                                No transactions yet
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    
    <!-- Sidebar Widgets -->
    <section class="flex w-full flex-col space-x-0 lg:flex-row lg:space-x-6 2xl:w-[400px] 2xl:flex-col 2xl:space-x-0">
        <!-- Accounts Widget -->
        <div class="mb-6 w-full rounded-lg bg-white px-[42px] py-5 lg:mb-0 lg:w-1/2 2xl:mb-6 2xl:w-full">
            <h3 class="text-lg font-bold text-bgray-900 mb-4">Your Accounts</h3>
            
            @foreach($accounts as $account)
            <div class="flex items-center justify-between py-3 border-b border-bgray-200 last:border-0">
                <div>
                    <p class="font-medium text-bgray-900">{{ $account->name }}</p>
                    <p class="text-sm text-bgray-600">**** {{ substr($account->number, -4) }}</p>
                </div>
                <p class="font-bold text-bgray-900">${{ number_format($account->balance, 2) }}</p>
            </div>
            @endforeach
        </div>
        
        <!-- Quick Actions Widget -->
        <div class="flex w-full flex-col justify-between rounded-lg bg-white lg:w-1/2 2xl:w-full">
            <div class="p-6">
                <h3 class="text-lg font-bold text-bgray-900 mb-4">Quick Actions</h3>
                
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('transactions.transfer') }}" class="p-4 text-center rounded-lg bg-bgray-100 hover:bg-success-50 transition">
                        <svg class="w-8 h-8 mx-auto mb-2 text-success-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        <span class="text-sm font-medium">Transfer</span>
                    </a>
                    
                    <a href="#" class="p-4 text-center rounded-lg bg-bgray-100 hover:bg-success-50 transition">
                        <svg class="w-8 h-8 mx-auto mb-2 text-success-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span class="text-sm font-medium">Deposit</span>
                    </a>
                    
                    <a href="#" class="p-4 text-center rounded-lg bg-bgray-100 hover:bg-success-50 transition">
                        <svg class="w-8 h-8 mx-auto mb-2 text-success-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        <span class="text-sm font-medium">Pay Bills</span>
                    </a>
                    
                    <a href="{{ route('statements') }}" class="p-4 text-center rounded-lg bg-bgray-100 hover:bg-success-50 transition">
                        <svg class="w-8 h-8 mx-auto mb-2 text-success-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span class="text-sm font-medium">Statements</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection