@extends('layouts.dashboard')

@section('title', 'Wallet - VaultBank')
@section('page-title', 'My Wallet')

@section('content')
<!-- Accounts Section -->
<div class="mb-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Accounts</h3>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach($accounts as $account)
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">{{ $account->account_type }}</p>
                    <p class="text-xs text-gray-400 mt-1 font-mono">{{ $account->account_number }}</p>
                </div>
                @if($account->account_type == 'checking')
                    <i class="fas fa-building-columns text-amber-500 text-xl"></i>
                @else
                    <i class="fas fa-piggy-bank text-amber-500 text-xl"></i>
                @endif
            </div>
            
            <p class="text-3xl font-bold text-gray-900">${{ number_format($account->balance, 2) }}</p>
            
            <div class="mt-4 grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500">Available</p>
                    <p class="font-medium text-gray-900">${{ number_format($account->available_balance, 2) }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Interest Rate</p>
                    <p class="font-medium text-gray-900">{{ $account->interest_rate }}%</p>
                </div>
            </div>
            
            <div class="mt-4 flex space-x-3">
                <button class="flex-1 px-4 py-2 bg-amber-50 text-amber-700 rounded-lg text-sm font-medium hover:bg-amber-100 transition-colors">
                    Transfer
                </button>
                <button class="flex-1 px-4 py-2 border border-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                    Statement
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Cards Section -->
<div>
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Cards</h3>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach($cards as $card)
        <div class="relative overflow-hidden rounded-xl p-6 text-white" style="background: linear-gradient(135deg, #1e2b3a 0%, #0f1a24 100%);">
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
                    <span class="text-gray-300">Used: ${{ number_format($card->credit_limit - $card->available_credit, 0) }}</span>
                </div>
                <div class="mt-2 h-1 bg-white bg-opacity-20 rounded-full overflow-hidden">
                    <div class="h-full bg-amber-500" style="width: {{ (($card->credit_limit - $card->available_credit) / $card->credit_limit) * 100 }}%"></div>
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endsection