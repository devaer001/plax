<header class="dashboard-header">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <!-- Mobile Menu Toggle -->
            <button onclick="toggleSidebar()" class="lg:hidden text-gray-600 hover:text-gray-900">
                <i class="fas fa-bars text-xl"></i>
            </button>
            
            <!-- Page Title -->
            <h1 class="text-xl font-semibold text-gray-900">@yield('page-title', 'Dashboard')</h1>
        </div>
        
        <div class="flex items-center gap-6">
            <!-- Search -->
            <div class="header-search hidden md:flex">
                <i class="fas fa-search text-gray-400"></i>
                <input type="text" placeholder="Search transactions...">
            </div>
            
            <!-- Dark Mode Toggle (ready) -->
            <button onclick="toggleDarkMode()" class="text-gray-600 hover:text-gray-900">
                <i class="fas fa-moon text-xl"></i>
            </button>
            
            <!-- Notifications -->
            <button class="notification-badge text-gray-600 hover:text-gray-900">
                <i class="fa-regular fa-bell text-xl"></i>
            </button>
            
            <!-- User Menu -->
            <div class="user-menu relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center gap-3">
                    @php
                        $profilePhoto = auth()->user()->profile_photo 
                            ? (str_starts_with(auth()->user()->profile_photo, 'http') 
                                ? auth()->user()->profile_photo 
                                : Storage::url(auth()->user()->profile_photo))
                            : null;
                    @endphp
                    <div class="user-avatar">
                        @if($profilePhoto)
                            <img src="{{ $profilePhoto }}" class="w-full h-full object-cover rounded-full" alt="{{ auth()->user()->name }}">
                        @else
                            {{ substr(auth()->user()->name, 0, 1) }}
                        @endif
                    </div>
                    <div class="hidden lg:block text-left">
                        <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                    </div>
                    <i class="fas fa-chevron-down text-xs text-gray-500"></i>
                </button>
                
                <!-- Dropdown -->
                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50">
                    <a href="{{ route('dashboard.profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
                    <a href="{{ route('dashboard.settings') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Settings</a>
                    <div class="border-t border-gray-100 my-1"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>