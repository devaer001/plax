<div class="mil-top-panel">
    <div class="container">
        <a href="{{ route('home') }}" class="mil-logo">
            <img src="{{ asset('assets/vaultbank/images/logo.png') }}" alt="VaultBank" width="83" height="32">
        </a>
        <nav class="mil-top-menu">
            <ul>
                <li class="{{ request()->routeIs('home') ? 'mil-active' : '' }}">
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li class="{{ request()->routeIs('about') ? 'mil-active' : '' }}">
                    <a href="{{ route('about') }}">About</a>
                </li>
                <li class="{{ request()->routeIs('services') ? 'mil-active' : '' }}">
                    <a href="{{ route('services') }}">Services</a>
                </li>
                <li class="{{ request()->routeIs('contact') ? 'mil-active' : '' }}">
                    <a href="{{ route('contact') }}">Contact</a>
                </li>
            </ul>
        </nav>
        <div class="mil-menu-buttons">
            <a href="{{ route('login') }}" class="mil-btn mil-sm">Log in</a>
            <div class="mil-menu-btn">
                <span></span>
            </div>
        </div>
    </div>
</div>