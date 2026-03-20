@extends('layouts.public')

@section('title', 'Reset Password - VaultBank')

@section('content')
<!-- Simple Header -->
<div class="mil-banner mil-banner-inner" style="min-height: auto;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h2 class="mil-mb-10">Reset Password</h2>
                <div class="mil-breadcrumbs">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Reset Password</li>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reset Form - REDUCED SPACING -->
<div style="padding: 40px 0 80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5">
                <div class="mil-icon-box mil-with-bg" style="padding: 40px;">
                    
                    @if (session('status'))
                        <div style="background: #22C55E; color: white; padding: 15px; border-radius: 10px; margin-bottom: 30px;">
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    <p class="mil-text-s mil-soft mil-mb-30">Enter your email and we'll send you a link to reset your password.</p>
                    
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        
                        <!-- Email -->
                        <div class="mil-mb-30">
                            <label class="mil-text-s mil-mb-5" style="display: block;">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="mil-input" style="height: 50px;" required>
                            @error('email')
                                <span class="mil-text-xs mil-accent" style="margin-top: 5px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <!-- Submit -->
                        <button type="submit" class="mil-btn mil-md" style="width: 100%;">Send Reset Link</button>
                        
                        <!-- Back to Login -->
                        <p class="mil-text-center mil-mt-20" style="margin-top: 20px;">
                            <a href="{{ route('login') }}" class="mil-text-s mil-accent">Back to Login</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection