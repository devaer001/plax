@extends('layouts.public')

@section('title', 'Contact Us - VaultBank')

@section('content')
<!-- Page Banner -->
<div class="mil-banner mil-banner-inner">
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <h1 class="mil-mb-30">Contact Us</h1>
                <p class="mil-text-m mil-soft mil-mb-30">We're here to help 24/7. Reach out anytime.</p>
                <div class="mil-breadcrumbs">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Contact</li>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Contact Info -->
<div class="mil-p-160-160">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 mil-mb-60">
                <h4 class="mil-mb-20">Visit Us</h4>
                <p class="mil-text-m mil-soft">123 Financial District<br>New York, NY 10004</p>
            </div>
            <div class="col-xl-4 mil-mb-60">
                <h4 class="mil-mb-20">Call Us</h4>
                <p class="mil-text-m mil-soft">+1 (800) 123-4567<br>24/7 Customer Support</p>
            </div>
            <div class="col-xl-4 mil-mb-60">
                <h4 class="mil-mb-20">Email Us</h4>
                <p class="mil-text-m mil-soft">support@vaultbank.com<br>We reply within 1 hour</p>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="row mil-mt-80">
            <div class="col-xl-8 offset-xl-2">
                <form>
                    <div class="row">
                        <div class="col-md-6 mil-mb-30">
                            <input class="mil-input" type="text" placeholder="Your Name">
                        </div>
                        <div class="col-md-6 mil-mb-30">
                            <input class="mil-input" type="email" placeholder="Your Email">
                        </div>
                        <div class="col-12 mil-mb-30">
                            <textarea class="mil-input" rows="6" placeholder="Your Message"></textarea>
                        </div>
                        <div class="col-12 mil-text-center">
                            <button class="mil-btn mil-md">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection