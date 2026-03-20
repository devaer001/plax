@extends('layouts.public')

@section('title', 'Services - VaultBank')

@section('content')
<!-- Page Banner -->
<div class="mil-banner mil-banner-inner">
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <h1 class="mil-mb-30">Our Services</h1>
                <p class="mil-text-m mil-soft mil-mb-30">Simple, transparent banking products designed to help you reach your financial goals.</p>
                <div class="mil-breadcrumbs">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Services</li>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Services Grid -->
<div class="mil-p-160-160">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 mil-mb-60">
                <div class="mil-icon-box mil-with-bg mil-p-60-30">
                    <h4 class="mil-mb-20">Checking Account</h4>
                    <p class="mil-text-s mil-soft mil-mb-30">No monthly fees. No minimum balance. Free ATM access nationwide. Get your paycheck up to 2 days early with direct deposit.</p>
                    <a href="/register" class="mil-link mil-accent">Open Account →</a>
                </div>
            </div>
            <div class="col-xl-4 mil-mb-60">
                <div class="mil-icon-box mil-with-bg mil-p-60-30">
                    <h4 class="mil-mb-20">Savings Account</h4>
                    <p class="mil-text-s mil-soft mil-mb-30">Earn 4.5% APY on your savings. No minimum balance. Automatic savings features to help you reach your goals faster.</p>
                    <a href="/register" class="mil-link mil-accent">Start Saving →</a>
                </div>
            </div>
            <div class="col-xl-4 mil-mb-60">
                <div class="mil-icon-box mil-with-bg mil-p-60-30">
                    <h4 class="mil-mb-20">Credit Card</h4>
                    <p class="mil-text-s mil-soft mil-mb-30">No annual fee. 2% cashback on all purchases. Build credit with responsible use. No foreign transaction fees.</p>
                    <a href="/register" class="mil-link mil-accent">Apply Now →</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection