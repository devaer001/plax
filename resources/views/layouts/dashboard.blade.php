<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'VaultBank - Dashboard')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vaultbank/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vaultbank/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vaultbank/css/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vaultbank/css/output.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vaultbank/css/style.css') }}">
    
    <style>
        /* RESET & BASE */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: #F2FAFA;
            overflow-x: hidden;
        }
        
        /* SIDEBAR */
        .sidebar-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background: #0D5152 !important;
            color: white;
            z-index: 50;
            overflow-y: auto;
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
        }
        
        /* Sidebar navigation - ALL TEXT WHITE NOW */
        .sidebar-wrapper .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            margin: 4px 16px;
            border-radius: 8px;
            color: white !important;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .sidebar-wrapper .nav-item i {
            width: 20px;
            color: white !important;
            font-size: 1.1rem;
        }
        
        .sidebar-wrapper .nav-item span {
            color: white !important;  /* FORCED WHITE */
        }
        
        .sidebar-wrapper .nav-item:hover {
            background: #03A6A6;
        }
        
        .sidebar-wrapper .nav-item.active {
            background: #F27457;
        }
        
        .sidebar-wrapper .nav-item.active i,
        .sidebar-wrapper .nav-item.active span {
            color: white !important;
        }
        
        .sidebar-wrapper .nav-section {
            padding: 20px 24px 8px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 600;
        }
        
        /* MAIN CONTENT */
        .body-wrapper {
            margin-left: 280px;
            width: calc(100% - 280px);
            min-height: 100vh;
            background: #F2FAFA;
            transition: margin-left 0.3s ease;
        }
        
        /* HEADER - TITLE REMOVED */
        .dashboard-header {
            background: white;
            border-bottom: 1px solid #A0CDCD;
            padding: 16px 32px;
            position: sticky;
            top: 0;
            z-index: 40;
            width: 100%;
        }
        
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 100%;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        /* TITLE REMOVED - just toggler now */
        .header-right {
            display: flex;
            align-items: center;
            gap: 24px;
        }
        
        .header-search {
            background: #F2FAFA;
            border: 1px solid #A0CDCD;
            border-radius: 40px;
            padding: 8px 20px;
            width: 320px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .header-search input {
            background: transparent;
            border: none;
            outline: none;
            width: 100%;
            font-size: 0.95rem;
        }
        
        .header-search input::placeholder {
            color: #A0CDCD;
        }
        
        .header-search i {
            color: #A0CDCD;
        }
        
        .user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #F2FAFA;
            border: 2px solid #0D5152;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0D5152;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .notification-badge {
            position: relative;
            color: #0D5152;
        }
        
        .notification-badge::after {
            content: '';
            position: absolute;
            top: -2px;
            right: -2px;
            width: 10px;
            height: 10px;
            background: #F27457;
            border-radius: 50%;
            border: 2px solid white;
        }
        
        /* DARK MODE TOGGLE - RESTORED */
        .dark-mode-toggle {
            color: #0D5152;
            cursor: pointer;
            transition: color 0.2s ease;
        }
        
        .dark-mode-toggle:hover {
            color: #03A6A6;
        }
        
        /* MAIN CONTENT AREA */
        .content-area {
            padding: 32px;
            width: 100%;
            max-width: 100%;
        }
        
        /* CARDS - ALL TEXT CONTRAST FIXED */
        .account-card {
            background: linear-gradient(135deg, #0D5152 0%, #03A6A6 100%);
            border-radius: 16px;
            padding: 24px;
            color: white;
            height: 100%;
            box-shadow: 0 4px 12px rgba(13, 81, 82, 0.15);
        }
        
        .account-card .account-type {
            color: white !important;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            opacity: 0.9;
        }
        
        .account-card .account-number {
            color: white !important;
            font-size: 0.8rem;
            font-family: monospace;
            margin-top: 4px;
            opacity: 0.8;
        }
        
        .account-card .balance {
            font-size: 2rem;
            font-weight: 700;
            color: white !important;
            margin-top: 12px;
        }
        
        .account-card .available {
            color: white !important;
            font-size: 0.8rem;
            margin-top: 4px;
            opacity: 0.8;
        }
        
        .account-card .card-footer {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .account-card .card-footer span {
            color: white !important;
            opacity: 0.8;
            font-size: 0.8rem;
        }
        
        .account-card .card-footer button {
            color: white !important;
            font-size: 0.8rem;
            font-weight: 500;
            background: none;
            border: none;
            cursor: pointer;
            opacity: 1;
        }
        
        .bank-card {
            background: linear-gradient(135deg, #0D5152 0%, #062828 100%);
            border-radius: 16px;
            padding: 24px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(13, 81, 82, 0.2);
        }
        
        .bank-card::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -10%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(242, 116, 87, 0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .bank-card .card-brand {
            color: #F27457;
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 2;
        }
        
        .bank-card .card-number {
            font-family: 'Courier New', monospace;
            font-size: 1.3rem;
            letter-spacing: 2px;
            margin-top: 16px;
            position: relative;
            z-index: 2;
            color: white !important;
        }
        
        .bank-card .card-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.7rem;
            text-transform: uppercase;
        }
        
        .bank-card .card-value {
            color: white !important;
            font-weight: 500;
            font-size: 1rem;
        }
        
        .badge-credit {
            background: #F27457;
            color: white !important;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            position: relative;
            z-index: 2;
        }
        
        .badge-debit {
            background: #03A6A6;
            color: white !important;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            position: relative;
            z-index: 2;
        }
        
        /* TRANSACTION ITEMS */
        .transaction-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px;
            border-bottom: 1px solid #A0CDCD;
            transition: all 0.2s ease;
        }
        
        .transaction-item:hover {
            background: rgba(160, 205, 205, 0.2);
            border-radius: 8px;
        }
        
        .transaction-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #F2FAFA;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0D5152;
            font-size: 1.2rem;
        }
        
        .transaction-amount.credit {
            color: #03A6A6;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .transaction-amount.debit {
            color: #0D5152;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .transaction-description {
            color: #0D5152;
            font-weight: 500;
        }
        
        .transaction-date {
            color: #A0CDCD;
            font-size: 0.8rem;
        }
        
        /* GRID SYSTEMS */
        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            width: 100%;
        }
        
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            width: 100%;
        }
        
        /* MOBILE RESPONSIVENESS */
        @media (max-width: 1024px) {
            .grid-4 {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .sidebar-wrapper {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar-wrapper.active {
                transform: translateX(0);
            }
            
            .body-wrapper {
                margin-left: 0;
                width: 100%;
            }
            
            .aside-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 45;
            }
            
            .aside-overlay.active {
                display: block;
            }
            
            .header-content {
                flex-wrap: wrap;
                gap: 12px;
            }
            
            .header-left {
                width: 100%;
            }
            
            .header-right {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
            }
            
            .header-search {
                width: 100%;
                max-width: 100%;
            }
            
            .grid-4, .grid-2 {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            
            .content-area {
                padding: 16px;
            }
        }
        
        /* UPGRADE CARD */
        .upgrade-card {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            padding: 16px;
            background: rgba(242, 116, 87, 0.1);
            border-radius: 12px;
            border: 1px solid rgba(242, 116, 87, 0.2);
            backdrop-filter: blur(5px);
        }
        
        .upgrade-card p {
            color: white;
        }
        
        .upgrade-card .text-muted {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.75rem;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="layout-wrapper">
        <div class="relative flex">
            <!-- Sidebar -->
            <aside class="sidebar-wrapper">
                <!-- Logo -->
                <div class="h-20 flex items-center px-6 border-b border-white border-opacity-10">
                    <a href="{{ route('dashboard.home') }}" class="text-xl font-bold text-white">
                        Vault<span style="color: #F27457;">Bank</span>
                    </a>
                </div>
                
                <!-- Navigation -->
                <div class="py-4">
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
                            <button type="submit" class="nav-item w-full text-left" style="color: #ef4444 !important;">
                                <i class="fas fa-sign-out-alt" style="color: #ef4444 !important;"></i>
                                <span style="color: #ef4444 !important;">Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Upgrade Card -->
                <div class="upgrade-card">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-crown" style="color: #F27457; margin-top: 2px;"></i>
                        <div>
                            <p class="text-sm font-medium text-white">Premium Banking</p>
                            <p class="text-muted">2% cashback on all purchases</p>
                            <button class="mt-2 text-xs" style="color: #F27457;">Upgrade →</button>
                        </div>
                    </div>
                </div>
            </aside>
            
            <!-- Mobile Overlay -->
            <div class="aside-overlay" onclick="toggleSidebar()"></div>
            
            <!-- Main Content -->
            <div class="body-wrapper">
                <!-- Header - TITLE REMOVED -->
                <header class="dashboard-header">
                    <div class="header-content">
                        <div class="header-left">
                            <!-- Mobile Menu Toggle -->
                            <button onclick="toggleSidebar()" class="lg:hidden" style="color: #0D5152;">
                                <i class="fas fa-bars text-xl"></i>
                            </button>
                            
                            <!-- Desktop spacer (no title) -->
                            <div></div>
                        </div>
                        
                        <div class="header-right">
                            <!-- Search -->
                            <div class="header-search hidden md:flex">
                                <i class="fas fa-search"></i>
                                <input type="text" placeholder="Search transactions...">
                            </div>
                            
                            <!-- Dark Mode Toggle - RESTORED -->
                            <button class="dark-mode-toggle" onclick="toggleDarkMode()">
                                <i class="fas fa-moon text-xl"></i>
                            </button>
                            
                            <!-- Notifications -->
                            <button class="notification-badge">
                                <i class="fa-regular fa-bell text-xl"></i>
                            </button>
                            
                            <!-- User Menu -->
                            <div class="user-menu relative" x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center gap-3">
                                    <div class="user-avatar">
                                        @if(auth()->user()->profile_photo)
                                            <img src="{{ Storage::url(auth()->user()->profile_photo) }}" class="w-full h-full object-cover rounded-full">
                                        @else
                                            {{ substr(auth()->user()->name, 0, 1) }}
                                        @endif
                                    </div>
                                    <div class="hidden lg:block text-left">
                                        <p class="text-sm font-medium" style="color: #0D5152;">{{ auth()->user()->name }}</p>
                                        <p class="text-xs" style="color: #A0CDCD;">{{ auth()->user()->email }}</p>
                                    </div>
                                    <i class="fas fa-chevron-down text-xs" style="color: #A0CDCD;"></i>
                                </button>
                                
                                <!-- Dropdown -->
                                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-[#A0CDCD] py-1 z-50" style="display: none;">
                                    <a href="{{ route('dashboard.profile') }}" class="block px-4 py-2 text-sm hover:bg-[#F2FAFA]" style="color: #0D5152;">Profile</a>
                                    <a href="{{ route('dashboard.settings') }}" class="block px-4 py-2 text-sm hover:bg-[#F2FAFA]" style="color: #0D5152;">Settings</a>
                                    <div class="border-t border-[#A0CDCD] my-1"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm hover:bg-[#F2FAFA]" style="color: #F27457;">Logout</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>
                
                <!-- Page Content -->
                <main class="content-area">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="{{ asset('assets/vaultbank/js/jquery-3.6.0.min.js') }}"></script>
    <script>
        AOS.init();
        
        function toggleSidebar() {
            document.querySelector('.sidebar-wrapper')?.classList.toggle('active');
            document.querySelector('.aside-overlay')?.classList.toggle('active');
        }
        
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
        }
        
        // Load saved theme
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
        
        // Prevent zoom on input focus for iOS
        document.addEventListener('touchstart', function(e) {
            if (e.target.nodeName === 'INPUT' || e.target.nodeName === 'TEXTAREA') {
                e.stopPropagation();
            }
        }, { passive: true });
    </script>
    <script src="{{ asset('assets/vaultbank/js/aos.js') }}"></script>
    <script src="{{ asset('assets/vaultbank/js/slick.min.js') }}"></script>
    <script src="{{ asset('assets/vaultbank/js/flatpickr.js') }}"></script>
    <script src="{{ asset('assets/vaultbank/js/chart.js') }}"></script>
    <script src="{{ asset('assets/vaultbank/js/main.js') }}"></script>
    
    @stack('scripts')
</body>
</html>