@extends('layouts.dashboard')

@section('title', 'Beneficiaries - VaultBank')
@section('page-title', 'Beneficiaries')

@section('content')
<div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD]">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-semibold text-[#0D5152]">Saved Beneficiaries</h3>
        <button onclick="openAddBeneficiaryModal()" class="px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition flex items-center gap-2">
            <i class="fas fa-plus"></i>Add New
        </button>
    </div>
    
    @if($beneficiaries->isEmpty())
    <div class="text-center py-12">
        <i class="fas fa-users text-4xl text-[#A0CDCD] mb-3"></i>
        <p class="text-[#0D5152]">No beneficiaries added yet</p>
        <button onclick="openAddBeneficiaryModal()" class="mt-4 px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition">
            Add Your First Beneficiary
        </button>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        @foreach($beneficiaries as $beneficiary)
        <div class="flex items-center justify-between p-4 border border-[#A0CDCD] rounded-lg hover:shadow-sm transition group">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-[#F2FAFA] flex items-center justify-center">
                    <i class="fas fa-user text-[#0D5152] text-xl"></i>
                </div>
                <div>
                    <p class="font-medium text-[#0D5152]">{{ $beneficiary->name }}</p>
                    <p class="text-xs text-[#A0CDCD]">{{ $beneficiary->bank_name }} • {{ substr($beneficiary->account_number, -4) }}</p>
                </div>
            </div>
            <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition">
                <button onclick="editBeneficiary({{ $beneficiary->id }})" class="w-8 h-8 rounded-full bg-[#F2FAFA] flex items-center justify-center hover:bg-[#A0CDCD] hover:bg-opacity-30">
                    <i class="fas fa-edit text-[#0D5152]"></i>
                </button>
                <button onclick="deleteBeneficiary({{ $beneficiary->id }})" class="w-8 h-8 rounded-full bg-[#F2FAFA] flex items-center justify-center hover:bg-[#F27457] hover:bg-opacity-30">
                    <i class="fas fa-trash text-[#F27457]"></i>
                </button>
                <button onclick="transferToBeneficiary({{ $beneficiary->id }})" class="w-8 h-8 rounded-full bg-[#0D5152] flex items-center justify-center hover:bg-[#03A6A6]">
                    <i class="fas fa-paper-plane text-white"></i>
                </button>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

<!-- Add Beneficiary Modal -->
<div id="beneficiaryModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-[#0D5152]">Add Beneficiary</h3>
            <button onclick="closeBeneficiaryModal()" class="text-[#A0CDCD] hover:text-[#0D5152]">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form action="{{ route('dashboard.beneficiaries.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-[#0D5152] mb-2">Beneficiary Name</label>
                    <input type="text" name="name" class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-[#0D5152] mb-2">Account Number</label>
                    <input type="text" name="account_number" class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-[#0D5152] mb-2">Bank Name</label>
                    <input type="text" name="bank_name" class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-[#0D5152] mb-2">Bank Code (Optional)</label>
                    <input type="text" name="bank_code" class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]">
                </div>
            </div>
            
            <div class="flex gap-3 mt-6">
                <button type="submit" class="flex-1 px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition">
                    Save Beneficiary
                </button>
                <button type="button" onclick="closeBeneficiaryModal()" class="flex-1 px-4 py-2 border border-[#A0CDCD] text-[#0D5152] rounded-lg text-sm font-medium hover:bg-[#F2FAFA] transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddBeneficiaryModal() {
    document.getElementById('beneficiaryModal').classList.remove('hidden');
}

function closeBeneficiaryModal() {
    document.getElementById('beneficiaryModal').classList.add('hidden');
}

function editBeneficiary(id) {
    window.location.href = `/dashboard/beneficiaries/${id}/edit`;
}

function deleteBeneficiary(id) {
    if (confirm('Are you sure you want to delete this beneficiary?')) {
        window.location.href = `/dashboard/beneficiaries/${id}/delete`;
    }
}

function transferToBeneficiary(id) {
    window.location.href = `/dashboard/transfer?beneficiary=${id}`;
}
</script>
@endsection