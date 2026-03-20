@extends('layouts.public')

@section('title', 'Sign Up - VaultBank')

@section('content')
<!-- Simple Header -->
<div class="mil-banner mil-banner-inner" style=" min-height: auto;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h2 class="mil-mb-10">Create Account</h2>
                <div class="mil-breadcrumbs">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Sign Up</li>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Register Form - REDUCED SPACING -->
<div style="padding: 40px 0 80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5">
                <div class="mil-icon-box mil-with-bg" style="padding: 40px;">
                    
                    @if ($errors->any())
                        <div style="background: #F27457; color: white; padding: 15px; border-radius: 10px; margin-bottom: 30px;">
                            @foreach ($errors->all() as $error)
                                <p style="margin: 0; font-size: 14px;">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <!-- Name -->
                        <div class="mil-mb-20">
                            <label class="mil-text-s mil-mb-5" style="display: block;">Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="mil-input" style="height: 50px;" required>
                        </div>
                        
                        <!-- Email -->
                        <div class="mil-mb-20">
                            <label class="mil-text-s mil-mb-5" style="display: block;">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="mil-input" style="height: 50px;" required>
                        </div>
                        
                        <!-- Password -->
                        <div class="mil-mb-20">
                            <label class="mil-text-s mil-mb-5" style="display: block;">Password</label>
                            <input type="password" name="password" class="mil-input" style="height: 50px;" required>
                        </div>
                        
                        <!-- Confirm Password -->
                        <div class="mil-mb-20">
                            <label class="mil-text-s mil-mb-5" style="display: block;">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="mil-input" style="height: 50px;" required>
                        </div>
                        
                        <!-- Terms -->
                        <div class="mil-mb-30">
                            <label style="display: flex; align-items: center; gap: 8px;">
                                <input type="checkbox" name="terms" required style="width: 16px; height: 16px;">
                                <span class="mil-text-s mil-soft">I agree to the <a href="#" class="mil-accent">Terms</a> and <a href="#" class="mil-accent">Privacy Policy</a></span>
                            </label>
                        </div>
                        
                        <!-- Submit -->
                        <button type="submit" class="mil-btn mil-md" style="width: 100%;">Create Account</button>
                        
                        <!-- Login Link -->
                        <p class="mil-text-center mil-mt-20" style="margin-top: 20px;">
                            <span class="mil-text-s mil-soft">Already have an account?</span>
                            <a href="{{ route('login') }}" class="mil-text-s mil-accent" style="margin-left: 5px;">Log in</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection