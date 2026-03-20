@extends('layouts.dashboard')

@section('title', 'Transfer Money - VaultBank')
@section('page-title', 'Transfer Money')

@section('content')
@if(session('error'))
    <div class="mb-4 p-4 bg-[#F27457] bg-opacity-10 border border-[#F27457] rounded-lg text-[#F27457] flex items-center gap-3">
        <i class="fas fa-exclamation-circle"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Transfer Form -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD]">
            <h3 class="text-lg font-semibold text-[#0D5152] mb-4">Make a Transfer</h3>
            
            <form action="{{ route('dashboard.transfer.preview') }}" method="POST" id="transferForm">
                @csrf
                
                <!-- Transfer Type Tabs -->
                <div class="flex gap-2 mb-6 pb-2 border-b border-[#A0CDCD]">
                    <button type="button" onclick="setTransferType('internal')" class="transfer-type-btn active px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium">Internal Transfer</button>
                    <button type="button" onclick="setTransferType('external')" class="transfer-type-btn px-4 py-2 text-[#0D5152] hover:bg-[#F2FAFA] rounded-lg text-sm font-medium">External Transfer</button>
                </div>
                
                <!-- From Account -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-[#0D5152] mb-2">From Account</label>
                    <select name="from_account" class="w-full px-4 py-3 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" required>
                        <option value="">Select account</option>
                        @foreach($accounts as $account)
                            <option value="{{ $account->id }}" data-balance="{{ $account->balance }}">
                                {{ $account->account_type }} • {{ $account->masked_number }} • ${{ number_format($account->balance, 2) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Internal Transfer Fields -->
                <div id="internalFields">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-[#0D5152] mb-2">To Account (Internal)</label>
                        <select name="to_account_internal" class="w-full px-4 py-3 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]">
                            <option value="">Select account</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}">
                                    {{ $account->account_type }} • {{ $account->masked_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <!-- External Transfer Fields -->
                <div id="externalFields" class="hidden space-y-4">
                    <!-- Beneficiary Dropdown -->
                    <div>
                        <label class="block text-sm font-medium text-[#0D5152] mb-2">Select Beneficiary</label>
                        <select name="beneficiary_id" class="w-full px-4 py-3 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]">
                            <option value="">Select beneficiary</option>
                            @foreach($beneficiaries as $beneficiary)
                                <option value="{{ $beneficiary->id }}" 
                                        data-bank="{{ $beneficiary->bank_name }}"
                                        data-account="{{ $beneficiary->account_number }}"
                                        data-swift="{{ $beneficiary->swift_code ?? '' }}">
                                    {{ $beneficiary->name }} • {{ $beneficiary->bank_name }} • {{ substr($beneficiary->account_number, -4) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Or Add New Beneficiary -->
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-[#A0CDCD]"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-white text-[#A0CDCD]">OR add new beneficiary</span>
                        </div>
                    </div>
                    
                    <!-- New Beneficiary Fields -->
                    <div>
                        <label class="block text-sm font-medium text-[#0D5152] mb-2">Beneficiary Name</label>
                        <input type="text" name="new_beneficiary_name" class="w-full px-4 py-3 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-[#0D5152] mb-2">Account Number</label>
                        <input type="text" name="new_beneficiary_account" class="w-full px-4 py-3 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-[#0D5152] mb-2">Bank Name</label>
                        <input type="text" name="new_beneficiary_bank" class="w-full px-4 py-3 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]">
                    </div>
                    
                    <!-- SWIFT Code Field - For external transfers -->
                    <div id="swiftField">
                        <label class="block text-sm font-medium text-[#0D5152] mb-2">SWIFT/BIC Code <span class="text-xs text-[#F27457]">*Required</span></label>
                        <input type="text" name="new_beneficiary_swift" class="w-full px-4 py-3 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" placeholder="e.g., CHASUS33">
                        <p class="text-xs text-[#A0CDCD] mt-1">International transfers require SWIFT code</p>
                    </div>
                </div>
                
                <!-- Amount -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-[#0D5152] mb-2">Amount ($)</label>
                    <input type="number" name="amount" step="0.01" min="0.01" class="w-full px-4 py-3 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" required>
                    <p id="balanceWarning" class="text-xs text-[#F27457] hidden mt-1">Insufficient balance</p>
                </div>
                
                <!-- Description -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-[#0D5152] mb-2">Description (Optional)</label>
                    <input type="text" name="description" class="w-full px-4 py-3 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" placeholder="e.g., Rent, Gift, etc.">
                </div>
                
                <!-- Beneficiary Email for Auto-Notification -->
                <div class="mt-4 p-4 bg-[#F2FAFA] rounded-lg">
                    <label class="flex items-center gap-2">
                        <i class="fas fa-envelope text-[#03A6A6]"></i>
                        <span class="text-sm font-medium text-[#0D5152]">Notify Beneficiary via Email</span>
                    </label>
                    <input type="email" name="beneficiary_email" class="w-full px-4 py-3 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152] mt-2" placeholder="beneficiary@example.com">
                    <p class="text-xs text-[#A0CDCD] mt-2">They'll receive an automatic email when transfer completes</p>
                </div>
                
                <!-- Continue Button (NOT Submit) -->
                <div class="mt-6">
                    <button type="button" onclick="previewTransfer()" class="w-full px-6 py-3 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition-colors">
                        <i class="fas fa-arrow-right mr-2"></i>Continue to Verification
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Quick Info Sidebar -->
    <div class="lg:col-span-1">
        <!-- Recent Beneficiaries -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD] mb-6">
            <h3 class="text-lg font-semibold text-[#0D5152] mb-4">Quick Transfer</h3>
            
            <div class="space-y-3">
                @forelse($beneficiaries->take(3) as $beneficiary)
                <div class="flex items-center justify-between p-3 bg-[#F2FAFA] rounded-lg">
                    <div>
                        <p class="font-medium text-[#0D5152]">{{ $beneficiary->name }}</p>
                        <p class="text-xs text-[#A0CDCD]">{{ $beneficiary->bank_name }}</p>
                    </div>
                    <button onclick="quickTransfer({{ $beneficiary->id }})" class="text-[#03A6A6] hover:text-[#0D5152]">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
                @empty
                <p class="text-sm text-[#A0CDCD]">No beneficiaries yet</p>
                @endforelse
            </div>
            
            <a href="{{ route('dashboard.beneficiaries') }}" class="block text-center mt-4 text-sm text-[#03A6A6] hover:underline">
                Manage Beneficiaries
            </a>
        </div>
        
        <!-- Transfer Limits -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD]">
            <h3 class="text-lg font-semibold text-[#0D5152] mb-4">Transfer Limits</h3>
            
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-sm text-[#A0CDCD]">Per Transaction</span>
                    <span class="text-sm font-medium text-[#0D5152]">$10,000</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-[#A0CDCD]">Daily Limit</span>
                    <span class="text-sm font-medium text-[#0D5152]">$25,000</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-[#A0CDCD]">Monthly Limit</span>
                    <span class="text-sm font-medium text-[#0D5152]">$100,000</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div id="previewModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-[#0D5152]">Review Transfer</h3>
            <button onclick="closePreviewModal()" class="text-[#A0CDCD] hover:text-[#0D5152]">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div id="previewDetails" class="space-y-3 mb-6">
            <!-- Filled by JavaScript -->
        </div>
        
        <div class="flex gap-3">
            <button onclick="submitTransfer()" class="flex-1 px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition">
                <i class="fas fa-paper-plane mr-2"></i>Send Token
            </button>
            <button onclick="closePreviewModal()" class="flex-1 px-4 py-2 border border-[#A0CDCD] text-[#0D5152] rounded-lg text-sm font-medium hover:bg-[#F2FAFA] transition">
                Cancel
            </button>
        </div>
    </div>
</div>

<script>
let transferType = 'internal';
let formData = {};

function setTransferType(type) {
    transferType = type;
    
    document.querySelectorAll('.transfer-type-btn').forEach(btn => {
        btn.classList.remove('bg-[#0D5152]', 'text-white');
        btn.classList.add('text-[#0D5152]', 'hover:bg-[#F2FAFA]');
    });
    event.target.classList.add('bg-[#0D5152]', 'text-white');
    event.target.classList.remove('text-[#0D5152]', 'hover:bg-[#F2FAFA]');
    
    document.getElementById('internalFields').classList.toggle('hidden', type !== 'internal');
    document.getElementById('externalFields').classList.toggle('hidden', type !== 'external');
}

function quickTransfer(beneficiaryId) {
    setTransferType('external');
    document.querySelector('select[name="beneficiary_id"]').value = beneficiaryId;
    document.getElementById('transferForm').scrollIntoView({ behavior: 'smooth' });
}

function previewTransfer() {
    // Gather form data
    const fromAccount = document.querySelector('select[name="from_account"]');
    const amount = document.querySelector('input[name="amount"]').value;
    const description = document.querySelector('input[name="description"]').value || 'Transfer';
    const beneficiaryEmail = document.querySelector('input[name="beneficiary_email"]').value;
    
    if (!fromAccount.value) {
        alert('Please select a source account');
        return;
    }
    
    if (!amount || amount <= 0) {
        alert('Please enter a valid amount');
        return;
    }
    
    let toDetails = '';
    if (transferType === 'internal') {
        const toAccount = document.querySelector('select[name="to_account_internal"]');
        if (!toAccount.value) {
            alert('Please select a destination account');
            return;
        }
        toDetails = toAccount.options[toAccount.selectedIndex].text;
    } else {
        const beneficiarySelect = document.querySelector('select[name="beneficiary_id"]');
        if (beneficiarySelect.value) {
            toDetails = beneficiarySelect.options[beneficiarySelect.selectedIndex].text;
        } else {
            const newName = document.querySelector('input[name="new_beneficiary_name"]').value;
            const newAccount = document.querySelector('input[name="new_beneficiary_account"]').value;
            const newBank = document.querySelector('input[name="new_beneficiary_bank"]').value;
            const newSwift = document.querySelector('input[name="new_beneficiary_swift"]').value;
            
            if (!newName || !newAccount || !newBank) {
                alert('Please fill in all new beneficiary details');
                return;
            }
            toDetails = `${newName} - ${newBank}`;
        }
    }
    
    // Show preview
    document.getElementById('previewDetails').innerHTML = `
        <div class="flex justify-between py-2 border-b border-[#A0CDCD]">
            <span class="text-[#A0CDCD]">From:</span>
            <span class="text-[#0D5152] font-medium">${fromAccount.options[fromAccount.selectedIndex].text}</span>
        </div>
        <div class="flex justify-between py-2 border-b border-[#A0CDCD]">
            <span class="text-[#A0CDCD]">To:</span>
            <span class="text-[#0D5152] font-medium">${toDetails}</span>
        </div>
        <div class="flex justify-between py-2 border-b border-[#A0CDCD]">
            <span class="text-[#A0CDCD]">Amount:</span>
            <span class="text-[#0D5152] font-bold">$${parseFloat(amount).toFixed(2)}</span>
        </div>
        <div class="flex justify-between py-2">
            <span class="text-[#A0CDCD]">Notify:</span>
            <span class="text-[#0D5152]">${beneficiaryEmail || 'No email provided'}</span>
        </div>
    `;
    
    document.getElementById('previewModal').classList.remove('hidden');
}

function closePreviewModal() {
    document.getElementById('previewModal').classList.add('hidden');
}

function submitTransfer() {
    // Submit the form to trigger token generation
    document.getElementById('transferForm').submit();
}

// Balance validation
document.querySelector('select[name="from_account"]')?.addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    window.selectedFromBalance = selected.dataset.balance;
});

document.querySelector('input[name="amount"]')?.addEventListener('input', function() {
    const amount = parseFloat(this.value) || 0;
    const warning = document.getElementById('balanceWarning');
    
    if (window.selectedFromBalance && amount > window.selectedFromBalance) {
        warning.classList.remove('hidden');
    } else {
        warning.classList.add('hidden');
    }
});
</script>
@endsection