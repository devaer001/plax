@extends('layouts.dashboard')

@section('title', 'Dashboard - VaultBank')
@section('page-title', 'Overview')

@section('content')
<!-- Account Summary Cards -->
<div class="grid grid-cols-1 gap-6 lg:grid-cols-2 xl:grid-cols-4 mb-6">
    @foreach($accounts as $account)
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">{{ $account->account_type }}</p>
                <p class="text-xs text-gray-400 mt-1 font-mono">{{ $account->masked_number }}</p>
            </div>
            @if($account->account_type == 'checking')
                <i class="fas fa-building-columns text-amber-500 text-xl"></i>
            @else
                <i class="fas fa-piggy-bank text-amber-500 text-xl"></i>
            @endif
        </div>
        
        <div class="mt-2">
            <p class="text-2xl font-bold text-gray-900">${{ number_format($account->balance, 2) }}</p>
            <p class="text-xs text-gray-500 mt-1">Available: ${{ number_format($account->available_balance, 2) }}</p>
        </div>
        
        <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
            <span class="text-xs text-gray-500">{{ $account->interest_rate }}% APY</span>
            <button class="text-xs text-amber-600 hover:text-amber-700 font-medium">Details →</button>
        </div>
    </div>
    @endforeach
</div>

<!-- Cards Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    @foreach($cards as $card)
    <div class="relative overflow-hidden rounded-xl p-6 text-white" style="background: linear-gradient(135deg, #1e2b3a 0%, #0f1a24 100%);">
        <!-- Card Pattern -->
        <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 1px); background-size: 20px 20px;"></div>
        
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-xs text-gray-400 tracking-wider">{{ strtoupper($card->card_brand) }}</p>
                <p class="text-lg font-light mt-1 tracking-widest">{{ $card->masked_number }}</p>
            </div>
            @if($card->card_type == 'credit')
                <span class="px-2 py-1 bg-amber-500 text-gray-900 text-xs font-bold rounded">CREDIT</span>
            @else
                <span class="px-2 py-1 bg-emerald-600 text-white text-xs font-bold rounded">DEBIT</span>
            @endif
        </div>
        
        <div class="mt-8 relative z-10">
            <p class="text-xs text-gray-400">Card Holder</p>
            <p class="font-medium">{{ $card->card_holder_name }}</p>
        </div>
        
        <div class="mt-4 flex justify-between items-center relative z-10">
            <div>
                <p class="text-xs text-gray-400">Expires</p>
                <p class="font-medium">{{ $card->expiry_date->format('m/yy') }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400">CVV</p>
                <p class="font-medium font-mono">•••</p>
            </div>
        </div>
        
        @if($card->card_type == 'credit')
        <div class="mt-4 pt-4 border-t border-white border-opacity-20 relative z-10">
            <div class="flex justify-between text-sm">
                <span class="text-gray-300">Limit: ${{ number_format($card->credit_limit, 0) }}</span>
                <span class="text-gray-300">Available: ${{ number_format($card->available_credit, 0) }}</span>
            </div>
        </div>
        @endif
    </div>
    @endforeach
</div>

<!-- Recent Transactions -->
<div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-gray-900">Recent Transactions</h3>
        <a href="{{ route('dashboard.transactions') }}" class="text-sm text-amber-600 hover:text-amber-700 font-medium">View All →</a>
    </div>
    
    <div class="space-y-1">
        @foreach($recentTransactions as $transaction)
        <div class="flex items-center justify-between py-3 hover:bg-gray-50 px-2 rounded-lg transition-colors">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center">
                    @if($transaction->category == 'Shopping')
                        <i class="fas fa-shopping-bag text-gray-600"></i>
                    @elseif($transaction->category == 'Income')
                        <i class="fas fa-arrow-down text-emerald-600"></i>
                    @elseif(str_contains($transaction->description, 'Starbucks'))
                        <i class="fas fa-mug-hot text-gray-600"></i>
                    @elseif(str_contains($transaction->description, 'Uber'))
                        <i class="fas fa-car text-gray-600"></i>
                    @elseif(str_contains($transaction->description, 'Netflix'))
                        <i class="fas fa-film text-gray-600"></i>
                    @elseif(str_contains($transaction->description, 'Amazon'))
                        <i class="fas fa-box text-gray-600"></i>
                    @else
                        <i class="fas fa-credit-card text-gray-600"></i>
                    @endif
                </div>
                <div>
                    <p class="font-medium text-gray-900">{{ $transaction->description }}</p>
                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($transaction->posted_at)->format('M d, Y · h:i A') }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-semibold {{ $transaction->direction == 'inbound' ? 'text-emerald-600' : 'text-gray-900' }}">
                    {{ $transaction->direction == 'inbound' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                </p>
                <p class="text-xs text-gray-500">{{ ucfirst($transaction->account->account_type) }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection