@extends('layouts.public')

@section('content')
<!-- Hero Banner -->
<div class="mil-banner mil-dissolve">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-6">
                <div class="mil-banner-text">
                    <!-- <h6 class="mil-text-gradient-2 mil-mb-20">VAULTBANK</h6> -->
                    <h1 class="mil-display mil-mb-30">Banking That Actually Works for You</h1>
                    <p class="mil-text-m mil-soft mil-mb-60">No monthly fees. No minimum balances. Just smart banking from your phone with 4.5% APY savings.</p>
                    <div class="mil-buttons-frame">
                        <a href="/register" class="mil-btn mil-md mil-add-arrow">Open Account → 5 min</a>
                        <a href="#features" class="mil-btn mil-md mil-light mil-add-play">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="mil-banner-img">
                    <img src="{{ asset('assets/vaultbank/images/1.png') }}" alt="VaultBank App">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Trust Badges -->
<div class="mil-brands mil-p-80-80">
    <div class="container">
        <h5 class="mil-text-center mil-soft mil-mb-40">Trusted by 10,000+ customers nationwide</h5>
        <div class="row justify-content-center">
            <div class="col-3 col-md-2 mil-text-center">
                <div class="mil-brand">FDIC Insured</div>
            </div>
            <div class="col-3 col-md-2 mil-text-center">
                <div class="mil-brand">256-bit SSL</div>
            </div>
            <div class="col-3 col-md-2 mil-text-center">
                <div class="mil-brand">No Fees</div>
            </div>
            <div class="col-3 col-md-2 mil-text-center">
                <div class="mil-brand">4.5% APY</div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="mil-features mil-p-80-80" id="features">
    <div class="container">
        <div class="row justify-content-center mil-mb-80">
            <div class="col-xl-6 mil-text-center">
                <h2 class="mil-mb-30">Banking Built for You</h2>
                <p class="mil-text-m mil-soft">Everything you need in a modern bank account</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-4 mil-mb-30">
                <div class="mil-icon-box mil-with-bg mil-center">
                    <img src="{{ asset('assets/vaultbank/images/1.svg') }}" alt="No Fees" class="mil-mb-30">
                    <h5 class="mil-mb-20">Zero Monthly Fees</h5>
                    <p class="mil-text-s mil-soft">No monthly maintenance fees. No minimum balance requirements. Keep more of your money.</p>
                </div>
            </div>
            <div class="col-xl-4 mil-mb-30">
                <div class="mil-icon-box mil-with-bg mil-center">
                    <img src="{{ asset('assets/vaultbank/images/2.svg') }}" alt="High Yield" class="mil-mb-30">
                    <h5 class="mil-mb-20">4.5% APY Savings</h5>
                    <p class="mil-text-s mil-soft">Earn one of the highest savings rates in the nation. Automatically save with every purchase.</p>
                </div>
            </div>
            <div class="col-xl-4 mil-mb-30">
                <div class="mil-icon-box mil-with-bg mil-center">
                    <img src="{{ asset('assets/vaultbank/images/3.svg') }}" alt="Early Pay" class="mil-mb-30">
                    <h5 class="mil-mb-20">Get Paid Early</h5>
                    <p class="mil-text-s mil-soft">Receive your paycheck up to 2 days early with direct deposit. No waiting.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="mil-cta mil-p-80-80">
    <div class="container">
        <div class="mil-out-frame mil-p-80-80 mil-text-center" style="background: linear-gradient(135deg, #0D5152 0%, #1C6360 100%);">
            <h2 class="mil-light mil-mb-30">Ready for Better Banking?</h2>
            <p class="mil-dark-soft mil-mb-40">Join thousands who've switched to VaultBank. Open an account in 5 minutes.</p>
            <a href="/register" class="mil-btn mil-md mil-add-arrow">Open Your Account Now</a>
        </div>
    </div>
</div>
@endsection