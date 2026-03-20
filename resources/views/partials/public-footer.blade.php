<footer class="mil-footer-with-bg mil-p-160-0">
    <div class="container">
        <div class="row">
            <div class="col-xl-3">
                <a href="{{ route('home') }}" class="mil-footer-logo mil-mb-60">
                    <img src="{{ asset('assets/vaultbank/images/logo-2.png') }}" alt="VaultBank" width="28" height="32">
                </a>
            </div>
            <div class="col-xl-3 mil-mb-60">
                <h6 class="mil-mb-60">Useful Links</h6>
                <ul class="mil-footer-list">
                    <li class="mil-text-m mil-soft mil-mb-15"><a href="{{ route('home') }}">Home</a></li>
                    <li class="mil-text-m mil-soft mil-mb-15"><a href="{{ route('about') }}">About Us</a></li>
                    <li class="mil-text-m mil-soft mil-mb-15"><a href="{{ route('services') }}">Services</a></li>
                    <li class="mil-text-m mil-soft mil-mb-15"><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-xl-3 mil-mb-60">
                <h6 class="mil-mb-60">Help</h6>
                <ul class="mil-footer-list">
                    <li class="mil-text-m mil-soft mil-mb-15">123 Financial District, New York</li>
                    <li class="mil-text-m mil-soft mil-mb-15">+1 (800) 123-4567</li>
                    <li class="mil-text-m mil-soft mil-mb-15">support@vaultbank.com</li>
                </ul>
            </div>
            <div class="col-xl-3 mil-mb-80">
                <h6 class="mil-mb-60">Newsletter</h6>
                <form class="mil-subscripe-form-footer">
                    <input class="mil-input" type="email" placeholder="Email">
                    <button type="submit"><i class="far fa-envelope-open mil-dark"></i></button>
                </form>
            </div>
        </div>
        <div class="mil-footer-bottom">
            <div class="row">
                <div class="col-xl-6">
                    <p class="mil-text-s mil-soft">© {{ date('Y') }} VaultBank. All rights reserved.</p>
                </div>
                <div class="col-xl-6">
                    <p class="mil-text-s mil-text-right mil-sm-text-left mil-soft">VaultBank</p>
                </div>
            </div>
        </div>
    </div>
</footer>