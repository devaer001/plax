<aside class="sidebar-wrapper fixed top-0 left-0 h-full z-50">
    <!-- Logo -->
    <div class="h-20 flex items-center px-6 border-b border-white border-opacity-10">
        <a href="{{ route('dashboard.home') }}" class="text-xl font-bold text-white">
            Vault<span class="text-amber-500">Bank</span>
        </a>
    </div>
    
    <!-- Navigation -->
    <div class="py-6">
        <div class="nav-section">MAIN</div>
        
        <a href="{{ route('dashboard.home') }}" class="nav-item {{ request()->routeIs('dashboard.home') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i>
            <span>Overview</span>
        </a>
        
        <a href="{{ route('dashboard.transactions') }}" class="nav-item {{ request()->routeIs('dashboard.transactions') ? 'active' : '' }}">
            <i class="fas fa-arrow-right-arrow-left"></i>
            <span>Transactions</span>
        </a>

        <a href="{{ route('dashboard.transfer') }}" class="nav-item {{ request()->routeIs('dashboard.transfer') ? 'active' : '' }}">
            <i class="fas fa-exchange-alt"></i>
            <span>Transfer</span>
        </a>
        
        <a href="{{ route('dashboard.wallet') }}" class="nav-item {{ request()->routeIs('dashboard.wallet') ? 'active' : '' }}">
            <i class="fas fa-wallet"></i>
            <span>My Wallet</span>
        </a>
        
        <a href="{{ route('dashboard.beneficiaries') }}" class="nav-item {{ request()->routeIs('dashboard.beneficiaries') ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Beneficiaries</span>
        </a>
        
        <div class="nav-section mt-6">ACCOUNT</div>
        
        <a href="{{ route('dashboard.profile') }}" class="nav-item {{ request()->routeIs('dashboard.profile') ? 'active' : '' }}">
            <i class="fas fa-user-circle"></i>
            <span>Profile</span>
        </a>
        
        <a href="{{ route('dashboard.settings') }}" class="nav-item {{ request()->routeIs('dashboard.settings') ? 'active' : '' }}">
            <i class="fas fa-gear"></i>
            <span>Settings</span>
        </a>
        
        <!-- Logout -->
        <div class="mt-8 px-6">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item w-full text-left" style="color: #ef4444;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
    
    <!-- Upgrade Card -->
    <div class="absolute bottom-6 left-6 right-6 p-4 bg-amber-500 bg-opacity-10 rounded-xl border border-amber-500 border-opacity-20">
        <div class="flex items-start gap-3">
            <i class="fas fa-crown text-amber-500 mt-1"></i>
            <div>
                <p class="text-sm font-medium text-white">Premium Banking</p>
                <p class="text-xs text-gray-400 mt-1">Get 2% cashback on all purchases</p>
                <button class="mt-2 text-xs text-amber-500 hover:text-amber-400 font-medium">Upgrade →</button>
            </div>
        </div>
    </div>
</aside>