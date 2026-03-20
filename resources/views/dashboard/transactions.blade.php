@extends('layouts.dashboard')

@section('title', 'Transactions - VaultBank')
@section('page-title', 'Transactions')

@section('content')
<div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD]">
    <!-- Filters -->
    <div class="flex flex-wrap gap-3 mb-6 pb-4 border-b border-[#A0CDCD]">
        <button onclick="filterTransactions('all')" class="filter-btn active px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition">All</button>
        <button onclick="filterTransactions('income')" class="filter-btn px-4 py-2 text-[#0D5152] hover:bg-[#F2FAFA] rounded-lg text-sm font-medium transition">Income</button>
        <button onclick="filterTransactions('expenses')" class="filter-btn px-4 py-2 text-[#0D5152] hover:bg-[#F2FAFA] rounded-lg text-sm font-medium transition">Expenses</button>
        <button onclick="filterTransactions('transfer')" class="filter-btn px-4 py-2 text-[#0D5152] hover:bg-[#F2FAFA] rounded-lg text-sm font-medium transition">Transfers</button>
        
        <div class="flex-1"></div>
        
        <!-- Date Range Filter -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2 px-4 py-2 border border-[#A0CDCD] rounded-lg text-sm text-[#0D5152] hover:bg-[#F2FAFA]">
                <i class="fas fa-calendar"></i>
                <span>Last 30 days</span>
                <i class="fas fa-chevron-down text-xs"></i>
            </button>
            
            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-[#A0CDCD] py-1 z-50" style="display: none;">
                <button onclick="setDateRange(7)" class="block w-full text-left px-4 py-2 text-sm text-[#0D5152] hover:bg-[#F2FAFA]">Last 7 days</button>
                <button onclick="setDateRange(30)" class="block w-full text-left px-4 py-2 text-sm text-[#0D5152] hover:bg-[#F2FAFA]">Last 30 days</button>
                <button onclick="setDateRange(90)" class="block w-full text-left px-4 py-2 text-sm text-[#0D5152] hover:bg-[#F2FAFA]">Last 3 months</button>
                <button onclick="setDateRange(365)" class="block w-full text-left px-4 py-2 text-sm text-[#0D5152] hover:bg-[#F2FAFA]">Last year</button>
            </div>
        </div>
        
        <!-- Search -->
        <div class="relative">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-[#A0CDCD] text-sm"></i>
            <input type="text" id="searchInput" onkeyup="searchTransactions()" placeholder="Search transactions..." class="pl-10 pr-4 py-2 border border-[#A0CDCD] rounded-lg text-sm focus:outline-none focus:border-[#0D5152] w-[250px]">
        </div>
    </div>
    
    <!-- Transactions List -->
    <div id="transactionsList" class="space-y-1">
        @forelse($transactions as $transaction)
        <div class="transaction-item flex items-center justify-between py-4 px-4 hover:bg-[#F2FAFA] rounded-lg transition cursor-pointer" 
             data-type="{{ $transaction->transaction_type }}"
             data-amount="{{ $transaction->amount }}"
             data-date="{{ $transaction->posted_at->format('Y-m-d') }}">
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 rounded-full bg-[#F2FAFA] flex items-center justify-center">
                    @if($transaction->category == 'Shopping')
                        <i class="fas fa-shopping-bag text-[#0D5152]"></i>
                    @elseif($transaction->category == 'Income')
                        <i class="fas fa-arrow-down text-[#03A6A6]"></i>
                    @elseif($transaction->transaction_type == 'transfer')
                        <i class="fas fa-arrow-right-arrow-left text-[#0D5152]"></i>
                    @elseif($transaction->category == 'Transportation')
                        <i class="fas fa-car text-[#0D5152]"></i>
                    @elseif($transaction->category == 'Entertainment')
                        <i class="fas fa-film text-[#0D5152]"></i>
                    @elseif($transaction->category == 'Dining')
                        <i class="fas fa-utensils text-[#0D5152]"></i>
                    @else
                        <i class="fas fa-credit-card text-[#0D5152]"></i>
                    @endif
                </div>
                <div>
                    <p class="font-medium text-[#0D5152]">{{ $transaction->description }}</p>
                    <p class="text-xs text-[#A0CDCD]">{{ \Carbon\Carbon::parse($transaction->posted_at)->format('M d, Y · h:i A') }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-semibold {{ $transaction->direction == 'inbound' ? 'text-[#03A6A6]' : 'text-[#0D5152]' }}">
                    {{ $transaction->direction == 'inbound' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                </p>
                <p class="text-xs text-[#A0CDCD]">{{ ucfirst($transaction->account->account_type) }} • {{ $transaction->status }}</p>
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <i class="fas fa-receipt text-4xl text-[#A0CDCD] mb-3"></i>
            <p class="text-[#0D5152]">No transactions found</p>
        </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    <div class="mt-6 pt-4 border-t border-[#A0CDCD]">
        {{ $transactions->links() }}
    </div>
</div>

<script>
let currentFilter = 'all';
let currentDateRange = 30;
let searchTerm = '';

function filterTransactions(type) {
    currentFilter = type;
    
    // Update active button styling
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active', 'bg-[#0D5152]', 'text-white');
        btn.classList.add('text-[#0D5152]', 'hover:bg-[#F2FAFA]');
    });
    
    event.target.classList.add('active', 'bg-[#0D5152]', 'text-white');
    event.target.classList.remove('text-[#0D5152]', 'hover:bg-[#F2FAFA]');
    
    applyFilters();
}

function setDateRange(days) {
    currentDateRange = days;
    applyFilters();
}

function searchTransactions() {
    searchTerm = document.getElementById('searchInput').value.toLowerCase();
    applyFilters();
}

function applyFilters() {
    const transactions = document.querySelectorAll('.transaction-item');
    const cutoffDate = new Date();
    cutoffDate.setDate(cutoffDate.getDate() - currentDateRange);
    
    transactions.forEach(transaction => {
        const type = transaction.dataset.type;
        const date = new Date(transaction.dataset.date);
        const description = transaction.querySelector('.font-medium').innerText.toLowerCase();
        
        let typeMatch = currentFilter === 'all' || 
                       (currentFilter === 'income' && type === 'deposit') ||
                       (currentFilter === 'expenses' && (type === 'purchase' || type === 'withdrawal')) ||
                       (currentFilter === 'transfer' && type === 'transfer');
        
        let dateMatch = date >= cutoffDate;
        let searchMatch = searchTerm === '' || description.includes(searchTerm);
        
        if (typeMatch && dateMatch && searchMatch) {
            transaction.style.display = 'flex';
        } else {
            transaction.style.display = 'none';
        }
    });
}
</script>
@endsection