<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'VaultBank')</title>

    <!-- switzer font css -->
    <link rel="stylesheet" href="{{ asset('assets/vaultbank/fonts/css/switzer.css') }}">
    <!-- font awesome css -->
    <link rel="stylesheet" href="{{ asset('assets/vaultbank/fonts/css/font-awesome.min.css') }}">
    <!-- bootstrap grid css - THIS IS CRITICAL FOR RESPONSIVENESS -->
    <link rel="stylesheet" href="{{ asset('assets/vaultbank/css/plugins/bootstrap-grid.css') }}">
    <!-- swiper css -->
    <link rel="stylesheet" href="{{ asset('assets/vaultbank/css/plugins/swiper.min.css') }}">
    <!-- magnific popup -->
    <link rel="stylesheet" href="{{ asset('assets/vaultbank/css/plugins/magnific-popup.css') }}">
    <!-- plax css -->
    <link rel="stylesheet" href="{{ asset('assets/vaultbank/css/style.css') }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/vaultbank/images/favicon.ico') }}">
    

    @stack('styles')
</head>
<body>
    <!-- wrapper - KEEP EXACT PLAX STRUCTURE -->
    <div id="smooth-wrapper" class="mil-wrapper">

        <!-- preloader -->
        <div class="mil-preloader">
            <div class="mil-load"></div>
            <p class="h2 mil-mb-30"><span class="mil-light mil-counter" data-number="100">100</span><span class="mil-light">%</span></p>
        </div>

        <!-- scroll progress -->
        <div class="mil-progress-track">
            <div class="mil-progress"></div>
        </div>

        <!-- back to top -->
        <div class="progress-wrap active-progress"></div>

        <!-- header -->
        @include('partials.public-header')

        <!-- content -->
        <div id="smooth-content">
            @yield('content')
        </div>

        <!-- footer -->
        @include('partials.public-footer')
    </div>

    <!-- scripts - EXACT ORDER FROM PLAX -->
    <script src="{{ asset('assets/vaultbank/js/plugins/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vaultbank/js/plugins/swiper.min.js') }}"></script>
    <script src="{{ asset('assets/vaultbank/js/plugins/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/vaultbank/js/plugins/ScrollSmoother.min.js') }}"></script>
    <script src="{{ asset('assets/vaultbank/js/plugins/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/vaultbank/js/plugins/ScrollTo.min.js') }}"></script>
    <script src="{{ asset('assets/vaultbank/js/plugins/magnific-popup.js') }}"></script>
    <script src="{{ asset('assets/vaultbank/js/main.js') }}"></script>

    @stack('scripts')
</body>
</html>