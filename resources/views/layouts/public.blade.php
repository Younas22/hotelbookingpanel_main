<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials._seo')

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300;0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;0,14..32,800;1,14..32,400&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ url('public/assets/js/tailwind.config.js') }}"></script>

    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ url('public/assets/css/limoschedule.css') }}?v={{ filemtime(public_path('assets/css/limoschedule.css')) }}">

    <!-- Live chat & offer popup (chat.hotelbookingpanel.com) -->
    <script src="https://chat.hotelbookingpanel.com/offer-popup.js"></script>
    <script src="https://chat.hotelbookingpanel.com/widget.js"></script>

    @stack('styles')
</head>
<body>
@php
    $waSales = 'https://wa.me/12027043668?text=Hi%2C%20I%27m%20interested%20in%20HotelBookingPanel%20hotel%20booking%20software.%20Can%20we%20talk%3F';
    $navLink = 'nav-link text-[13.5px] font-medium px-3 py-2 rounded-lg block whitespace-nowrap transition-colors duration-150';
    $navOn   = 'text-blue-600 bg-blue-50';
    $navOff  = 'text-slate-600 hover:text-slate-900 hover:bg-slate-50';
@endphp

<!-- ─── Navbar ─── -->
<header id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-slate-200" role="banner">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-[66px] gap-4">

            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex-shrink-0 block" aria-label="HotelBookingPanel — Home">
                <img src="{{ url('public/logo/logo-white.png') }}" alt="HotelBookingPanel" class="h-[32px] w-auto block" width="890" height="130" loading="eager" decoding="sync">
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden xl:flex items-center" aria-label="Primary navigation">
                <ul class="flex items-center gap-0.5 list-none m-0 p-0">
                    <li><a href="{{ url('/') }}" class="{{ $navLink }} {{ request()->routeIs('home') ? $navOn : $navOff }}">Home</a></li>
                    <li><a href="{{ route('features') }}" class="{{ $navLink }} {{ request()->routeIs('features') ? $navOn : $navOff }}">Features</a></li>
                    <li class="hbp-nav-dd">
                        <button type="button" class="hbp-nav-dd__btn {{ $navLink }} {{ request()->routeIs('admin-panel') ? $navOn : $navOff }}" aria-haspopup="true" aria-expanded="false">
                            Solutions
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div class="hbp-nav-dd__menu" role="menu">
                            <a href="{{ url('/') }}#b2c" role="menuitem"><b>B2C Booking Website</b><small>Direct hotel bookings under your brand</small></a>
                            <a href="{{ url('/') }}#b2b-portal" role="menuitem"><b>B2B Agent Portal</b><small>A booking workspace for travel agents</small></a>
                            <a href="{{ route('admin-panel') }}" role="menuitem"><b>Admin Dashboard</b><small>Manage hotels, rates, bookings and payments</small></a>
                        </div>
                    </li>
                    <li><a href="{{ route('pricing') }}" class="{{ $navLink }} {{ request()->routeIs('pricing') ? $navOn : $navOff }}">Pricing</a></li>
                    <li><a href="{{ route('demo') }}" class="{{ $navLink }} {{ request()->routeIs('demo') ? $navOn : $navOff }}">Live Demo</a></li>
                    <li><a href="{{ route('contact') }}" class="{{ $navLink }} {{ request()->routeIs('contact') ? $navOn : $navOff }}">Contact</a></li>
                </ul>
            </nav>

            <!-- Desktop CTAs -->
            <div class="hidden xl:flex items-center gap-2 flex-shrink-0">
                <a href="{{ $waSales }}" target="_blank" rel="noopener" class="hbp-btn hbp-btn--outline hbp-btn--sm" data-cta="nav-sales">Talk to Sales</a>
                <a href="{{ route('contact') }}#quote" class="hbp-btn hbp-btn--primary hbp-btn--sm" data-cta="nav-quote">Get a Software Quote</a>
            </div>

            <!-- Mobile: compact CTA + hamburger -->
            <div class="xl:hidden flex items-center gap-2">
                <a href="{{ route('contact') }}#quote" class="hbp-btn hbp-btn--primary hbp-btn--sm hidden sm:inline-flex" data-cta="nav-quote-mobile">Get a Quote</a>
                <button id="hamburger" type="button"
                    class="flex flex-col justify-center items-center gap-[5.5px] w-10 h-10 rounded-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-50 flex-shrink-0 transition-all duration-200"
                    aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-menu">
                    <span class="hb-line hb-top block w-[18px] h-[1.5px] bg-slate-700 rounded-full"></span>
                    <span class="hb-line hb-mid block w-[18px] h-[1.5px] bg-slate-700 rounded-full"></span>
                    <span class="hb-line hb-bot block w-[13px] h-[1.5px] bg-slate-400 rounded-full"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="mobile-menu xl:hidden bg-white border-t border-slate-200" role="dialog" aria-label="Mobile navigation">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 py-3 pb-5">
            <ul class="list-none m-0 p-0 flex flex-col gap-0.5">
                <li><a href="{{ url('/') }}" class="mob-nav-item block text-[15px] font-semibold px-3 py-3 rounded-lg {{ request()->routeIs('home') ? $navOn : 'text-slate-700 hover:bg-slate-50' }}">Home</a></li>
                <li><a href="{{ route('features') }}" class="mob-nav-item block text-[15px] font-semibold px-3 py-3 rounded-lg {{ request()->routeIs('features') ? $navOn : 'text-slate-700 hover:bg-slate-50' }}">Features</a></li>
                <li class="hbp-mob-group">Solutions</li>
                <li><a href="{{ url('/') }}#b2c" class="mob-nav-item block text-[15px] font-medium px-3 py-3 rounded-lg text-slate-700 hover:bg-slate-50">B2C Booking Website</a></li>
                <li><a href="{{ url('/') }}#b2b-portal" class="mob-nav-item block text-[15px] font-medium px-3 py-3 rounded-lg text-slate-700 hover:bg-slate-50">B2B Agent Portal</a></li>
                <li><a href="{{ route('admin-panel') }}" class="mob-nav-item block text-[15px] font-medium px-3 py-3 rounded-lg {{ request()->routeIs('admin-panel') ? $navOn : 'text-slate-700 hover:bg-slate-50' }}">Admin Dashboard</a></li>
                <li class="hbp-mob-group">Company</li>
                <li><a href="{{ route('pricing') }}" class="mob-nav-item block text-[15px] font-semibold px-3 py-3 rounded-lg {{ request()->routeIs('pricing') ? $navOn : 'text-slate-700 hover:bg-slate-50' }}">Pricing</a></li>
                <li><a href="{{ route('demo') }}" class="mob-nav-item block text-[15px] font-semibold px-3 py-3 rounded-lg {{ request()->routeIs('demo') ? $navOn : 'text-slate-700 hover:bg-slate-50' }}">Live Demo</a></li>
                <li><a href="{{ route('faq') }}" class="mob-nav-item block text-[15px] font-semibold px-3 py-3 rounded-lg {{ request()->routeIs('faq') ? $navOn : 'text-slate-700 hover:bg-slate-50' }}">FAQ</a></li>
                <li><a href="{{ route('contact') }}" class="mob-nav-item block text-[15px] font-semibold px-3 py-3 rounded-lg {{ request()->routeIs('contact') ? $navOn : 'text-slate-700 hover:bg-slate-50' }}">Contact</a></li>
            </ul>
            <div class="mt-3 pt-4 border-t border-slate-200 grid gap-2">
                <a href="{{ route('contact') }}#quote" class="hbp-btn hbp-btn--primary hbp-btn--block" data-cta="mobile-quote">Get a Software Quote</a>
                <a href="{{ route('demo') }}" class="hbp-btn hbp-btn--outline hbp-btn--block">Explore Live Demo</a>
                <a href="{{ $waSales }}" target="_blank" rel="noopener" class="hbp-btn hbp-btn--wa hbp-btn--block" data-cta="mobile-sales">Talk to Sales on WhatsApp</a>
            </div>
        </div>
    </div>
</header>

<!-- ─── Page Content ─── -->
<main class="pt-[66px]">
    @yield('content')
</main>

<!-- Floating WhatsApp (Talk to Sales) -->
<a href="{{ $waSales }}" target="_blank" rel="noopener" class="hbp-wa-float" aria-label="Talk to sales on WhatsApp" data-cta="float-sales">
    <svg width="28" height="28" viewBox="0 0 24 24" fill="#ffffff" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M11.99 0C5.376 0 0 5.373 0 11.988c0 2.104.549 4.14 1.595 5.945L0 24l6.335-1.652A11.981 11.981 0 0011.99 24C18.604 24 24 18.627 24 12.012 24 5.373 18.604 0 11.99 0zm.01 21.823a9.886 9.886 0 01-5.03-1.372l-.362-.214-3.762.981.999-3.649-.235-.374a9.837 9.837 0 01-1.511-5.195c0-5.452 4.443-9.893 9.901-9.893 5.452 0 9.895 4.441 9.895 9.893 0 5.452-4.443 9.823-9.895 9.823z"/></svg>
</a>

<script src="{{ url('public/assets/js/limoschedule.js') }}?v={{ filemtime(public_path('assets/js/limoschedule.js')) }}"></script>
@stack('scripts')
</body>
</html>
