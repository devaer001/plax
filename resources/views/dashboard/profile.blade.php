@extends('layouts.dashboard')

@section('title', 'Profile - VaultBank')
@section('page-title', 'Profile Settings')

@section('content')
@if(session('success'))
    <div class="mb-4 p-4 bg-[#03A6A6] bg-opacity-10 border border-[#03A6A6] rounded-lg text-[#0D5152] flex items-center gap-3">
        <i class="fas fa-check-circle text-[#03A6A6]"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('info'))
    <div class="mb-4 p-4 bg-[#F27457] bg-opacity-10 border border-[#F27457] rounded-lg text-[#F27457] flex items-center gap-3">
        <i class="fas fa-info-circle"></i>
        <span>{{ session('info') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="mb-4 p-4 bg-[#F27457] bg-opacity-10 border border-[#F27457] rounded-lg text-[#F27457] flex items-center gap-3">
        <i class="fas fa-exclamation-circle"></i>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Profile Photo Card -->
    <div class="lg:col-span-1">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD]">
        <h3 class="text-lg font-semibold text-[#0D5152] mb-4">Profile Photo</h3>
        
        <div class="flex flex-col items-center">
            <div class="relative w-32 h-32 rounded-full overflow-hidden mb-4 border-4 border-[#A0CDCD] group">
                @php
                    $photoPath = auth()->user()->profile_photo;
                    $photoUrl = $photoPath ? asset('storage/' . $photoPath) : null;
                @endphp
                
                @if($photoPath)
                    <img src="{{ $photoUrl }}" class="w-full h-full object-cover" id="profilePreview" alt="Profile">
                @else
                    <div class="w-full h-full bg-[#F2FAFA] flex items-center justify-center" id="profilePreview">
                        <span class="text-4xl text-[#0D5152] font-light">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                @endif
                
                <!-- Upload overlay -->
                <!-- <label for="photo" class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer">
                    <i class="fas fa-camera text-white text-xl"></i>
                </label> -->
            </div>
            
            <!-- Separate form for photo upload -->
            <form action="{{ route('dashboard.profile.photo') }}" method="POST" enctype="multipart/form-data" id="photoForm">
                @csrf
                @method('PATCH')
                <input type="file" name="profile_photo" id="photo" class="hidden" accept="image/*" onchange="document.getElementById('photoForm').submit();">
            </form>
            
            <button type="button" onclick="document.getElementById('photo').click()" class="w-full px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition-colors mb-2">
                <i class="fas fa-upload mr-2"></i>Upload Photo
            </button>
            
            <p class="text-xs text-[#A0CDCD] text-center">JPG, PNG or GIF. Max 2MB.</p>
            
            @if($photoPath)
            <form action="{{ route('dashboard.profile.photo.remove') }}" method="POST" class="mt-2">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-[#F27457] hover:underline">Remove Photo</button>
            </form>
            @endif
        </div>
    </div>
    
        
        <!-- KYC Status Card -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD] mt-6">
            <h3 class="text-lg font-semibold text-[#0D5152] mb-4">Verification Status</h3>
            
            @php
                $kycStatus = auth()->user()->kyc_status ?? 'verified';
                $statusColor = $kycStatus == 'verified' ? '#03A6A6' : ($kycStatus == 'pending' ? '#F27457' : '#A0CDCD');
            @endphp
            
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm text-[#0D5152]">Identity Verification</span>
                <span class="px-3 py-1 rounded-full text-xs font-medium" style="background: {{ $statusColor }}10; color: {{ $statusColor }};">
                    {{ ucfirst($kycStatus) }}
                </span>
            </div>
            
            @if($kycStatus == 'verified')
                <div class="mt-4 h-2 bg-[#F2FAFA] rounded-full overflow-hidden">
                    <div class="h-full bg-[#03A6A6] rounded-full" style="width: 100%"></div>
                </div>
                <p class="text-xs text-[#A0CDCD] mt-2">Your account is fully verified</p>
            @elseif($kycStatus == 'pending')
                <div class="mt-4 p-3 bg-[#F27457] bg-opacity-10 rounded-lg">
                    <p class="text-xs text-[#F27457]">Verification in progress. This may take 1-2 business days.</p>
                </div>
            @else
                <button onclick="openKycModal()" class="mt-4 w-full px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition">
                    <i class="fas fa-id-card mr-2"></i>Verify Identity
                </button>
            @endif
        </div>
        
        <!-- Security Score Card - FIXED SVG -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD] mt-6">
            <h3 class="text-lg font-semibold text-[#0D5152] mb-4">Security Score</h3>
            
            <div class="flex items-center gap-6">
                <!-- Circular Progress - FIXED SVG -->
                <div class="relative" style="width: 80px; height: 80px;">
                    <svg viewBox="0 0 100 100" class="w-20 h-20 transform -rotate-90">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#F2FAFA" stroke-width="8"/>
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#03A6A6" stroke-width="8" 
                                stroke-dasharray="251.2" stroke-dashoffset="37.68" 
                                stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-lg font-bold text-[#0D5152]">85%</span>
                    </div>
                </div>
                
                <!-- Score Details -->
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fas fa-shield-alt text-[#03A6A6]"></i>
                        <span class="text-sm font-medium text-[#0D5152]">Good</span>
                    </div>
                    
                    <!-- Checklist -->
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-[#03A6A6] text-xs"></i>
                            <span class="text-xs text-[#A0CDCD]">Password strength</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-times-circle text-[#F27457] text-xs"></i>
                            <span class="text-xs text-[#A0CDCD]">Two-factor authentication</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-[#03A6A6] text-xs"></i>
                            <span class="text-xs text-[#A0CDCD]">Phone verified</span>
                        </div>
                    </div>
                    
                    <button class="mt-3 text-xs text-[#03A6A6] hover:underline">Enable 2FA →</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Personal Information Card -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD]">
            <h3 class="text-lg font-semibold text-[#0D5152] mb-4">Personal Information</h3>
            
            <!-- Non-editable info notice -->
            <div class="mb-4 p-3 bg-[#F2FAFA] rounded-lg text-xs text-[#0D5152] flex items-center gap-2">
                <i class="fas fa-shield-alt text-[#03A6A6]"></i>
                <span>For security, email and phone changes require verification.</span>
            </div>
            
            <form action="{{ route('dashboard.profile.update') }}" method="POST">
                @csrf
                @method('PATCH')
                
                <div class="space-y-4">
                    <!-- Row 1: Name and Email -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Name - Editable -->
                        <div>
                            <label class="block text-sm font-medium text-[#0D5152] mb-2">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" 
                                   class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" required>
                        </div>
                        
                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-[#0D5152] mb-2">Email Address</label>
                            <div class="flex flex-col sm:flex-row gap-2">
                                <input type="email" value="{{ auth()->user()->email }}" 
                                       class="flex-1 px-4 py-2 border border-[#A0CDCD] rounded-lg bg-[#F2FAFA] text-sm" readonly>
                                <button type="button" onclick="requestEmailChange()" 
                                        class="sm:w-auto px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition whitespace-nowrap">
                                    Change
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Row 2: Phone and DOB -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-medium text-[#0D5152] mb-2">Phone Number</label>
                            <div class="flex flex-col sm:flex-row gap-2">
                                <input type="text" value="{{ old('phone', auth()->user()->phone ?? 'Not set') }}" 
                                       class="flex-1 px-4 py-2 border border-[#A0CDCD] rounded-lg bg-[#F2FAFA] text-sm" readonly>
                                <button type="button" onclick="requestPhoneChange()" 
                                        class="sm:w-auto px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition whitespace-nowrap">
                                    Change
                                </button>
                            </div>
                        </div>
                        
                        <!-- Date of Birth -->
                        <div>
                            <label class="block text-sm font-medium text-[#0D5152] mb-2">Date of Birth</label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth', auth()->user()->date_of_birth) }}" 
                                   class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]">
                        </div>
                    </div>
                    
                    <!-- Address -->
                    <div>
                        <label class="block text-sm font-medium text-[#0D5152] mb-2">Address</label>
                        <input type="text" name="address" value="{{ old('address', auth()->user()->address) }}" 
                               class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]">
                    </div>
                    
                    <!-- Row 3: City, State, ZIP -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-[#0D5152] mb-2">City</label>
                            <input type="text" name="city" value="{{ old('city', auth()->user()->city) }}" 
                                   class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-[#0D5152] mb-2">State</label>
                            <input type="text" name="state" value="{{ old('state', auth()->user()->state) }}" 
                                   class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-[#0D5152] mb-2">ZIP Code</label>
                            <input type="text" name="zip_code" value="{{ old('zip_code', auth()->user()->zip_code) }}" 
                                   class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]">
                        </div>
                    </div>
                    
                    <!-- Country (read-only) -->
                    <div>
                        <label class="block text-sm font-medium text-[#0D5152] mb-2">Country</label>
                        <input type="text" value="{{ auth()->user()->country ?? 'United States' }}" 
                               class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg bg-[#F2FAFA]" readonly>
                    </div>
                </div>
                
                <div class="mt-6 flex gap-3">
                    <button type="submit" class="px-6 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition-colors">
                        <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                    <button type="reset" class="px-6 py-2 border border-[#A0CDCD] text-[#0D5152] rounded-lg text-sm font-medium hover:bg-[#F2FAFA] transition-colors">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Change Password Card -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD] mt-6">
            <h3 class="text-lg font-semibold text-[#0D5152] mb-4">Change Password</h3>
            
            <form action="{{ route('dashboard.password.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-[#0D5152] mb-2">Current Password</label>
                        <input type="password" name="current_password" class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-[#0D5152] mb-2">New Password</label>
                        <input type="password" name="new_password" class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-[#0D5152] mb-2">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" required>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="px-6 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition-colors">
                        <i class="fas fa-key mr-2"></i>Update Password
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Recent Activity -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD] mt-6">
            <h3 class="text-lg font-semibold text-[#0D5152] mb-4">Recent Account Activity</h3>
            
            <div class="space-y-3">
                <div class="flex items-center justify-between py-2 border-b border-[#F2FAFA]">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-mobile-alt text-[#A0CDCD]"></i>
                        <div>
                            <p class="text-sm text-[#0D5152]">Login from Chrome on macOS</p>
                            <p class="text-xs text-[#A0CDCD]">New York, NY • 2 hours ago</p>
                        </div>
                    </div>
                    <span class="text-xs text-[#03A6A6]">Current</span>
                </div>
                
                <div class="flex items-center justify-between py-2 border-b border-[#F2FAFA]">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-lock text-[#A0CDCD]"></i>
                        <div>
                            <p class="text-sm text-[#0D5152]">Password changed</p>
                            <p class="text-xs text-[#A0CDCD]">3 days ago</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center justify-between py-2">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-user-edit text-[#A0CDCD]"></i>
                        <div>
                            <p class="text-sm text-[#0D5152]">Profile updated</p>
                            <p class="text-xs text-[#A0CDCD]">1 week ago</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <a href="#" class="mt-3 text-xs text-[#03A6A6] hover:underline inline-block">View all activity →</a>
        </div>
    </div>
</div>

<!-- Email Change Modal -->
<div id="emailChangeModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-[#0D5152]">Change Email Address</h3>
            <button onclick="closeModal('emailChangeModal')" class="text-[#A0CDCD] hover:text-[#0D5152]">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <p class="text-sm text-[#0D5152] mb-4">We'll send a verification code to your new email address.</p>
        
        <form action="{{ route('dashboard.email.request') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-[#0D5152] mb-2">New Email Address</label>
                <input type="email" name="new_email" class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" required>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="flex-1 px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition">
                    Send Verification Code
                </button>
                <button type="button" onclick="closeModal('emailChangeModal')" class="flex-1 px-4 py-2 border border-[#A0CDCD] text-[#0D5152] rounded-lg text-sm font-medium hover:bg-[#F2FAFA] transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Phone Change Modal -->
<div id="phoneChangeModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-[#0D5152]">Change Phone Number</h3>
            <button onclick="closeModal('phoneChangeModal')" class="text-[#A0CDCD] hover:text-[#0D5152]">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <p class="text-sm text-[#0D5152] mb-4">We'll send a verification code to your new phone number.</p>
        
        <form action="{{ route('dashboard.phone.request') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-[#0D5152] mb-2">New Phone Number</label>
                <input type="tel" name="new_phone" class="w-full px-4 py-2 border border-[#A0CDCD] rounded-lg focus:outline-none focus:border-[#0D5152]" required>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="flex-1 px-4 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition">
                    Send Verification Code
                </button>
                <button type="button" onclick="closeModal('phoneChangeModal')" class="flex-1 px-4 py-2 border border-[#A0CDCD] text-[#0D5152] rounded-lg text-sm font-medium hover:bg-[#F2FAFA] transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(modalId) {
    document.getElementById(modalId).classList.remove('hidden');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}

function requestEmailChange() {
    openModal('emailChangeModal');
}

function requestPhoneChange() {
    openModal('phoneChangeModal');
}

function openKycModal() {
    alert('KYC verification will be available soon.');
}

// Auto-hide success messages after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const alerts = document.querySelectorAll('.bg-\\[\\#03A6A6\\]');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
});
</script>
@endsection