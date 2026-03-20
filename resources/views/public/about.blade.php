@extends('layouts.public')

@section('title', 'About Us - VaultBank')

@section('content')
<!-- Page Banner -->
<div class="mil-banner mil-banner-inner">
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <h1 class="mil-mb-30">About VaultBank</h1>
                <p class="mil-text-m mil-soft mil-mb-30">Modern banking with a mission to make financial services accessible, transparent, and fair for everyone.</p>
                <div class="mil-breadcrumbs">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>About</li>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mission -->
<div class="mil-p-160-160">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-6 mil-mb-80">
                <h2 class="mil-mb-30">Our Mission</h2>
                <p class="mil-text-m mil-soft mil-mb-30">We started VaultBank because we believed banking should be better. No hidden fees. No confusing fine print. Just honest, straightforward financial products that help people build wealth.</p>
                <p class="mil-text-m mil-soft">Today, we're serving over 10,000 customers across the country, helping them save more, spend smarter, and achieve their financial goals.</p>
            </div>
            <div class="col-xl-6 mil-mb-80">
                <img src="{{ asset('assets/vaultbank/images/about.png') }}" alt="About VaultBank">
            </div>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="mil-facts mil-p-80-80" style="background: linear-gradient(135deg, #0D5152 0%, #1C6360 100%);">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-md-6 mil-mb-30 mil-text-center">
                <h2 class="mil-light mil-display">10K+</h2>
                <p class="mil-light">Happy Customers</p>
            </div>
            <div class="col-xl-3 col-md-6 mil-mb-30 mil-text-center">
                <h2 class="mil-light mil-display">$100M+</h2>
                <p class="mil-light">In Customer Savings</p>
            </div>
            <div class="col-xl-3 col-md-6 mil-mb-30 mil-text-center">
                <h2 class="mil-light mil-display">4.5%</h2>
                <p class="mil-light">APY on Savings</p>
            </div>
            <div class="col-xl-3 col-md-6 mil-mb-30 mil-text-center">
                <h2 class="mil-light mil-display">24/7</h2>
                <p class="mil-light">Customer Support</p>
            </div>
        </div>
    </div>
</div>
@endsection