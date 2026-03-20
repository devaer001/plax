@extends('layouts.dashboard')

@section('title', 'Verify Transfer - VaultBank')
@section('page-title', 'Secure Verification')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl p-8 shadow-sm border border-[#A0CDCD]">
        <!-- Progress Steps -->
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-[#0D5152] text-white flex items-center justify-center font-bold">1</div>
                <span class="ml-2 text-sm font-medium text-[#0D5152]">Transfer Details</span>
            </div>
            <div class="w-16 h-1 bg-[#0D5152]"></div>
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-[#0D5152] text-white flex items-center justify-center font-bold">2</div>
                <span class="ml-2 text-sm font-medium text-[#0D5152]">Verification</span>
            </div>
            <div class="w-16 h-1 bg-[#A0CDCD]"></div>
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-[#A0CDCD] text-white flex items-center justify-center font-bold">3</div>
                <span class="ml-2 text-sm font-medium text-[#A0CDCD]">Confirmation</span>
            </div>
        </div>
        
        <!-- Transfer Summary -->
        <div class="bg-[#F2FAFA] p-6 rounded-lg mb-8">
            <h4 class="text-sm font-semibold text-[#0D5152] mb-4">Transfer Summary</h4>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-[#A0CDCD]">From:</span>
                    <span class="text-[#0D5152] font-medium">{{ $fromAccount->account_type }} • {{ $fromAccount->masked_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#A0CDCD]">To:</span>
                    <span class="text-[#0D5152] font-medium">{{ $toDisplay }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#A0CDCD]">Amount:</span>
                    <span class="text-[#0D5152] font-bold text-xl">${{ number_format($amount, 2) }}</span>
                </div>
                @if($description)
                <div class="flex justify-between">
                    <span class="text-[#A0CDCD]">Description:</span>
                    <span class="text-[#0D5152]">{{ $description }}</span>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Security Verification Section -->
        <div class="mb-8">
            <div class="text-center mb-6">
                <div class="w-16 h-16 mx-auto bg-[#F2FAFA] rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-shield-alt text-2xl text-[#0D5152]"></i>
                </div>
                <h3 class="text-xl font-bold text-[#0D5152] mb-2">Enter Verification Token</h3>
                <p class="text-sm text-[#A0CDCD]">We've sent a 6-digit token to <strong>{{ auth()->user()->email }}</strong></p>
            </div>
            
            <form action="{{ route('dashboard.transfer.confirm') }}" method="POST">
                @csrf
                <input type="hidden" name="transfer_data" value="{{ $encryptedData }}">
                
                <!-- 6-digit token input (3+3) -->
                <div class="flex justify-center gap-3 mb-6">
                    <input type="text" maxlength="3" class="token-input w-20 h-20 text-center text-3xl font-bold border-2 border-[#A0CDCD] rounded-lg focus:border-[#0D5152] focus:outline-none" autofocus>
                    <span class="text-3xl text-[#A0CDCD]">-</span>
                    <input type="text" maxlength="3" class="token-input w-20 h-20 text-center text-3xl font-bold border-2 border-[#A0CDCD] rounded-lg focus:border-[#0D5152] focus:outline-none">
                </div>
                
                <!-- Hidden combined token field -->
                <input type="hidden" name="token" id="combinedToken">
                
                <!-- Token Status -->
                <div class="flex items-center justify-center gap-4 mb-6">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-clock text-[#F27457] text-sm"></i>
                        <span class="text-sm text-[#0D5152]">Expires in <span id="timer">15:00</span></span>
                    </div>
                    <button type="button" onclick="resendToken()" class="text-sm text-[#03A6A6] hover:underline">
                        <i class="fas fa-redo-alt mr-1"></i>Resend Token
                    </button>
                </div>
                
                <!-- Confirm Button -->
                <button type="submit" class="w-full px-6 py-4 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition-colors text-lg">
                    <i class="fas fa-check-circle mr-2"></i>Confirm & Complete Transfer
                </button>
            </form>
        </div>
        
        <!-- Security Notice -->
        <div class="bg-[#F2FAFA] p-4 rounded-lg">
            <div class="flex items-start gap-3">
                <i class="fas fa-shield-alt text-[#03A6A6] mt-1"></i>
                <div>
                    <p class="text-sm font-medium text-[#0D5152]">Never share your token</p>
                    <p class="text-xs text-[#A0CDCD] mt-1">VaultBank will never ask for your token via phone or email.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Resend Token Modal -->
<div id="resendModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-[#0D5152]">Resend Verification Token</h3>
            <button onclick="closeResendModal()" class="text-[#A0CDCD] hover:text-[#0D5152]">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <p class="text-sm text-[#0D5152] mb-4">A new 6-digit token will be sent to your email.</p>
        
        <div class="flex gap-3">
            <button onclick="confirmResend()" class="flex-1 px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition">
                Yes, Resend Token
            </button>
            <button onclick="closeResendModal()" class="flex-1 px-4 py-2 border border-[#A0CDCD] text-[#0D5152] rounded-lg text-sm font-medium hover:bg-[#F2FAFA] transition">
                Cancel
            </button>
        </div>
    </div>
</div>

<script>
// Combine the two token inputs
const tokenInputs = document.querySelectorAll('.token-input');
const combinedToken = document.getElementById('combinedToken');

tokenInputs.forEach((input, index) => {
    input.addEventListener('input', function() {
        if (this.value.length === 3 && index < tokenInputs.length - 1) {
            tokenInputs[index + 1].focus();
        }
        combinedToken.value = tokenInputs[0].value + tokenInputs[1].value;
    });
    
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace' && this.value.length === 0 && index > 0) {
            tokenInputs[index - 1].focus();
        }
    });
});

// Timer functionality
let timeLeft = 900; // 15 minutes
const timerElement = document.getElementById('timer');

function updateTimer() {
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
    
    if (timeLeft > 0) {
        timeLeft--;
        setTimeout(updateTimer, 1000);
    } else {
        timerElement.innerHTML = '<span class="text-[#F27457]">Expired</span>';
    }
}
updateTimer();

function resendToken() {
    document.getElementById('resendModal').classList.remove('hidden');
}

function closeResendModal() {
    document.getElementById('resendModal').classList.add('hidden');
}

function confirmResend() {
    fetch('{{ route("dashboard.transfer.resend") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ transfer_data: '{{ $encryptedData }}' })
    })
    .then(response => response.json())
    .then(data => {
        closeResendModal();
        alert('New token sent to your email');
        timeLeft = 900;
        updateTimer();
    });
}
</script>
@endsection