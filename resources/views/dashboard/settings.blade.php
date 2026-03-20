@extends('layouts.dashboard')

@section('title', 'Settings - VaultBank')
@section('page-title', 'Settings')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Preferences Card -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD]">
            <h3 class="text-lg font-semibold text-[#0D5152] mb-4">Preferences</h3>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between py-3 border-b border-[#A0CDCD]">
                    <div>
                        <p class="font-medium text-[#0D5152]">Email Notifications</p>
                        <p class="text-sm text-[#A0CDCD]">Receive transaction alerts via email</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#03A6A6]"></div>
                    </label>
                </div>
                
                <div class="flex items-center justify-between py-3 border-b border-[#A0CDCD]">
                    <div>
                        <p class="font-medium text-[#0D5152]">SMS Notifications</p>
                        <p class="text-sm text-[#A0CDCD]">Get text alerts for large transactions</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#03A6A6]"></div>
                    </label>
                </div>
                
                <div class="flex items-center justify-between py-3 border-b border-[#A0CDCD]">
                    <div>
                        <p class="font-medium text-[#0D5152]">Weekly Summary</p>
                        <p class="text-sm text-[#A0CDCD]">Receive weekly account summary</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#03A6A6]"></div>
                    </label>
                </div>
            </div>
            
            <button class="mt-6 px-6 py-2 bg-[#0D5152] text-white rounded-lg text-sm font-medium hover:bg-[#03A6A6] transition-colors">
                Save Preferences
            </button>
        </div>
    </div>
    
    <!-- Security Card -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl p-6 shadow-sm border border-[#A0CDCD]">
            <h3 class="text-lg font-semibold text-[#0D5152] mb-4">Security</h3>
            
            <div class="space-y-4">
                <a href="#" class="block p-4 bg-[#F2FAFA] rounded-lg hover:bg-[#A0CDCD] hover:bg-opacity-20 transition">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-lock text-[#0D5152]"></i>
                        <div>
                            <p class="font-medium text-[#0D5152]">Change Password</p>
                            <p class="text-xs text-[#A0CDCD]">Last changed 30 days ago</p>
                        </div>
                    </div>
                </a>
                
                <a href="#" class="block p-4 bg-[#F2FAFA] rounded-lg hover:bg-[#A0CDCD] hover:bg-opacity-20 transition">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-shield-alt text-[#0D5152]"></i>
                        <div>
                            <p class="font-medium text-[#0D5152]">Two-Factor Auth</p>
                            <p class="text-xs text-[#A0CDCD]">Enhance account security</p>
                        </div>
                    </div>
                </a>
                
                <a href="#" class="block p-4 bg-[#F2FAFA] rounded-lg hover:bg-[#A0CDCD] hover:bg-opacity-20 transition">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-history text-[#0D5152]"></i>
                        <div>
                            <p class="font-medium text-[#0D5152]">Login History</p>
                            <p class="text-xs text-[#A0CDCD]">View recent activity</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Danger Zone -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-[#F27457] mt-6">
            <h3 class="text-lg font-semibold text-[#F27457] mb-4">Danger Zone</h3>
            
            <button class="w-full px-4 py-2 border border-[#F27457] text-[#F27457] rounded-lg text-sm font-medium hover:bg-[#F27457] hover:text-white transition-colors">
                Close Account
            </button>
        </div>
    </div>
</div>
@endsection