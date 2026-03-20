@extends('layouts.public')

@section('title', 'Login - VaultBank')

@section('content')
<!-- Simple Header -->
<div class="mil-banner mil-banner-inner" style="min-height: auto;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h2 class="mil-mb-10">Welcome Back</h2>
                <div class="mil-breadcrumbs">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Login</li>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Login Form - REDUCED SPACING -->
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
                    
                    <form method="POST" action="{{ route('login') }}">
                       <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        
                        <!-- Email -->
                        <div class="mil-mb-20">
                            <label class="mil-text-s mil-mb-5" style="display: block;">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="mil-input" style="height: 50px;" required autofocus>
                        </div>
                        
                        <!-- Password -->
                        <div class="mil-mb-20">
                            <label class="mil-text-s mil-mb-5" style="display: block;">Password</label>
                            <input type="password" name="password" class="mil-input" style="height: 50px;" required>
                        </div>
                        
                        <!-- Remember Me & Forgot Password -->
                        <div class="mil-mb-30" style="display: flex; justify-content: space-between; align-items: center;">
                            <label style="display: flex; align-items: center; gap: 8px;">
                                <input type="checkbox" name="remember" style="width: 16px; height: 16px;">
                                <span class="mil-text-s mil-soft">Remember me</span>
                            </label>
                            <a href="{{ route('password.request') }}" class="mil-text-s mil-accent">Forgot Password?</a>
                        </div>
                        
                        <!-- Submit -->
                        <button type="submit" class="mil-btn mil-md" style="width: 100%;">Log In</button>
                        
                        <!-- Sign Up Link -->
                        <p class="mil-text-center mil-mt-20" style="margin-top: 20px;">
                            <span class="mil-text-s mil-soft">Don't have an account?</span>
                            <a href="{{ route('register') }}" class="mil-text-s mil-accent" style="margin-left: 5px;">Sign up</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection