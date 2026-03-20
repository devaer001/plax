<aside class="sidebar-wrapper fixed top-0 z-30 block h-full w-[308px] bg-white sm:hidden xl:block">
    <div class="sidebar-header relative z-30 flex h-[108px] w-full items-center border-b border-r border-b-[#F7F7F7] border-r-[#F7F7F7] pl-[50px]">
        <a href="{{ route('dashboard') }}">
            <img src="{{ asset('assets/vaultbank/images/logo-color.svg') }}" class="block" alt="VaultBank" width="150">
            <img src="{{ asset('assets/vaultbank/images/logo-white.svg') }}" class="hidden" alt="VaultBank" width="150">
        </a>
        <button type="button" class="drawer-btn absolute right-0 top-auto" title="Ctrl+b">
            <span>
                <svg width="16" height="40" viewBox="0 0 16 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 10C0 4.47715 4.47715 0 10 0H16V40H10C4.47715 40 0 35.5228 0 30V10Z" fill="#22C55E"/>
                    <path d="M10 15L6 20.0049L10 25.0098" stroke="#ffffff" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </button>
    </div>
    
    <div class="sidebar-body overflow-style-none relative z-30 h-screen w-full overflow-y-scroll pb-[200px] pl-[48px] pt-[14px]">
        <div class="nav-wrapper mb-[36px] pr-[50px]">
            <!-- Menu Items -->
            <div class="item-wrapper mb-5">
                <h4 class="border-b border-bgray-200 text-sm font-medium leading-7 text-bgray-700">
                    Main Menu
                </h4>
                <ul class="mt-2.5">
                    <li class="item py-[11px] text-bgray-900 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}">
                            <div class="flex items-center space-x-2.5">
                                <span class="item-ico">
                                    <svg width="18" height="21" viewBox="0 0 18 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path class="path-1" d="M0 8.84719C0 7.99027 0.366443 7.17426 1.00691 6.60496L6.34255 1.86217C7.85809 0.515019 10.1419 0.515019 11.6575 1.86217L16.9931 6.60496C17.6336 7.17426 18 7.99027 18 8.84719V17C18 19.2091 16.2091 21 14 21H4C1.79086 21 0 19.2091 0 17V8.84719Z" fill="#1A202C"/>
                                        <path class="path-2" d="M5 17C5 14.7909 6.79086 13 9 13C11.2091 13 13 14.7909 13 17V21H5V17Z" fill="#22C55E"/>
                                    </svg>
                                </span>
                                <span class="item-text text-lg font-medium">Dashboard</span>
                            </div>
                        </a>
                    </li>
                    
                    <li class="item py-[11px] text-bgray-900 {{ request()->routeIs('transactions') ? 'active' : '' }}">
                        <a href="{{ route('transactions') }}">
                            <div class="flex items-center space-x-2.5">
                                <span class="item-ico">
                                    <svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M18 16V6C18 3.79086 16.2091 2 14 2H4C1.79086 2 0 3.79086 0 6V16C0 18.2091 1.79086 20 4 20H14C16.2091 20 18 18.2091 18 16Z" fill="#1A202C" class="path-1"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.25 8C4.25 7.58579 4.58579 7.25 5 7.25H13C13.4142 7.25 13.75 7.58579 13.75 8C13.75 8.41421 13.4142 8.75 13 8.75H5C4.58579 8.75 4.25 8.41421 4.25 8Z" fill="#22C55E" class="path-2"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.25 12C4.25 11.5858 4.58579 11.25 5 11.25H13C13.4142 11.25 13.75 11.5858 13.75 12C13.75 12.4142 13.4142 12.75 13 12.75H5C4.58579 12.75 4.25 12.4142 4.25 12Z" fill="#22C55E" class="path-2"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.25 16C4.25 15.5858 4.58579 15.25 5 15.25H9C9.41421 15.25 9.75 15.5858 9.75 16C9.75 16.4142 9.41421 16.75 9 16.75H5C4.58579 16.75 4.25 16.4142 4.25 16Z" fill="#22C55E" class="path-2"/>
                                    </svg>
                                </span>
                                <span class="item-text text-lg font-medium">Transactions</span>
                            </div>
                        </a>
                    </li>
                    
                    <li class="item py-[11px] text-bgray-900 {{ request()->routeIs('wallet') ? 'active' : '' }}">
                        <a href="{{ route('wallet') }}">
                            <div class="flex items-center space-x-2.5">
                                <span class="item-ico">
                                    <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M20 4C20 1.79086 18.2091 0 16 0H4C1.79086 0 0 1.79086 0 4V14C0 16.2091 1.79086 18 4 18H16C18.2091 18 20 16.2091 20 14V4Z" fill="#1A202C" class="path-1"/>
                                        <path d="M6 9C6 7.34315 4.65685 6 3 6H0V12H3C4.65685 12 6 10.6569 6 9Z" fill="#22C55E" class="path-2"/>
                                    </svg>
                                </span>
                                <span class="item-text text-lg font-medium">My Wallet</span>
                            </div>
                        </a>
                    </li>
                    
                    <li class="item py-[11px] text-bgray-900 {{ request()->routeIs('statements') ? 'active' : '' }}">
                        <a href="{{ route('statements') }}">
                            <div class="flex items-center space-x-2.5">
                                <span class="item-ico">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0 4C0 1.79086 1.79086 0 4 0H16C18.2091 0 20 1.79086 20 4V16C20 18.2091 18.2091 20 16 20H4C1.79086 20 0 18.2091 0 16V4Z" fill="#1A202C" class="path-1"/>
                                        <path d="M14 9C12.8954 9 12 9.89543 12 11V13C12 14.1046 12.8954 15 14 15C15.1046 15 16 14.1046 16 13V11C16 9.89543 15.1046 9 14 9Z" fill="#22C55E" class="path-2"/>
                                        <path d="M6 5C4.89543 5 4 5.89543 4 7V13C4 14.1046 4.89543 15 6 15C7.10457 15 8 14.1046 8 13V7C8 5.89543 7.10457 5 6 5Z" fill="#22C55E" class="path-2"/>
                                    </svg>
                                </span>
                                <span class="item-text text-lg font-medium">Statements</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="item-wrapper mb-5">
                <h4 class="border-b border-bgray-200 text-sm font-medium leading-7 text-bgray-700">
                    Account
                </h4>
                <ul class="mt-2.5">
                    <li class="item py-[11px] text-bgray-900 {{ request()->routeIs('profile') ? 'active' : '' }}">
                        <a href="{{ route('profile') }}">
                            <div class="flex items-center space-x-2.5">
                                <span class="item-ico">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <ellipse cx="12" cy="17.5" rx="7" ry="4" fill="#1A202C" class="path-1"/>
                                        <circle cx="12" cy="7" r="4" fill="#22C55E" class="path-2"/>
                                    </svg>
                                </span>
                                <span class="item-text text-lg font-medium">Profile</span>
                            </div>
                        </a>
                    </li>
                    
                    <li class="item py-[11px] text-bgray-900 {{ request()->routeIs('settings') ? 'active' : '' }}">
                        <a href="{{ route('settings') }}">
                            <div class="flex items-center space-x-2.5">
                                <span class="item-ico">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" fill="#22C55E"/>
                                        <path d="M19.4 15C18.9 16 18.1 16.7 17.2 17.2L19 20.6L16 21L15.2 18.2C14.3 18.5 13.3 18.6 12.3 18.6C11.3 18.6 10.3 18.5 9.4 18.2L8.6 21L5.6 20.6L7.4 17.2C6.5 16.7 5.7 16 5.2 15L2 14.5L3 11.8L2 9L5.2 8.5C5.7 7.5 6.5 6.8 7.4 6.3L5.6 3L8.6 2.5L9.4 5.3C10.3 5 11.3 4.9 12.3 4.9C13.3 4.9 14.3 5 15.2 5.3L16 2.5L19 3L17.2 6.4C18.1 6.9 18.9 7.6 19.4 8.6L22 9L21 12L22 14.5L19.4 15Z" fill="#1A202C"/>
                                    </svg>
                                </span>
                                <span class="item-text text-lg font-medium">Settings</span>
                            </div>
                        </a>
                    </li>
                    
                    <li class="item py-[11px] text-bgray-900">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center space-x-2.5 w-full text-left">
                                <span class="item-ico">
                                    <svg width="21" height="18" viewBox="0 0 21 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M17.1464 10.4394C16.8536 10.7323 16.8536 11.2072 17.1464 11.5001C17.4393 11.7929 17.9142 11.7929 18.2071 11.5001L19.5 10.2072C20.1834 9.52375 20.1834 8.41571 19.5 7.73229L18.2071 6.4394C17.9142 6.1465 17.4393 6.1465 17.1464 6.4394C16.8536 6.73229 16.8536 7.20716 17.1464 7.50006L17.8661 8.21973H11.75C11.3358 8.21973 11 8.55551 11 8.96973C11 9.38394 11.3358 9.71973 11.75 9.71973H17.8661L17.1464 10.4394Z" fill="#22C55E" class="path-2"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.75 17.75H12C14.6234 17.75 16.75 15.6234 16.75 13C16.75 12.5858 16.4142 12.25 16 12.25C15.5858 12.25 15.25 12.5858 15.25 13C15.25 14.7949 13.7949 16.25 12 16.25H8.21412C7.34758 17.1733 6.11614 17.75 4.75 17.75ZM8.21412 1.75H12C13.7949 1.75 15.25 3.20507 15.25 5C15.25 5.41421 15.5858 5.75 16 5.75C16.4142 5.75 16.75 5.41421 16.75 5C16.75 2.37665 14.6234 0.25 12 0.25H4.75C6.11614 0.25 7.34758 0.82673 8.21412 1.75Z" fill="#1A202C" class="path-1"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0 5C0 2.37665 2.12665 0.25 4.75 0.25C7.37335 0.25 9.5 2.37665 9.5 5V13C9.5 15.6234 7.37335 17.75 4.75 17.75C2.12665 17.75 0 15.6234 0 13V5Z" fill="#1A202C" class="path-1"/>
                                    </svg>
                                </span>
                                <span class="item-text text-lg font-medium">Logout</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Upgrade Banner -->
        <div class="upgrade-wrapper mb-[26px] h-[172px] w-full pr-[24px]">
            <div class="upgrade-banner relative h-full w-full rounded-lg" style="background-image: url({{ asset('assets/vaultbank/images/bg/upgrade-bg.png') }})">
                <div style="left: calc(50% - 20px); top: -20px" class="absolute flex h-10 w-10 items-center justify-center rounded-full border border-white bg-success-300">
                    <span>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14 12.75C14 11.7835 13.1046 11 12 11C10.8954 11 10 11.7835 10 12.75C10 13.7165 10.8954 14.5 12 14.5C13.1046 14.5 14 15.2835 14 16.25C14 17.2165 13.1046 18 12 18C10.8954 18 10 17.2165 10 16.25" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M12 9.5V11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12 18V19.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>
                <h1 class="mb-2 pt-8 text-center text-xl font-bold text-white">Premium Banking</h1>
                <p class="mb-2 px-7 text-center text-sm leading-5 text-white opacity-[0.5]">Get 2% cashback on all purchases</p>
                <div class="flex justify-center">
                    <a href="#" class="flex h-[36px] w-[134px] justify-center rounded-lg bg-success-300 hover:bg-success-400 transition">
                        <div class="flex items-center space-x-1.5">
                            <span class="text-sm font-semibold text-white">Upgrade</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="copy-write-text">
            <p class="text-sm text-[#969BA0]">© {{ date('Y') }} VaultBank</p>
        </div>
    </div>
</aside>