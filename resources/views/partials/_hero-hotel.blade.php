{{-- ═══════════════════════════════════════════════════════════════
     HOTELBOOKINGPANEL — HERO (B2B & B2C hotel booking software)
     Include with: @include('partials._hero-hotel')
═══════════════════════════════════════════════════════════════ --}}
<section class="hbp hbp-hero" aria-labelledby="hbp-hero-title">
    <div class="hbp-container">
        <div class="hbp-hero__grid">

            {{-- Copy --}}
            <div class="section-fade">
                <span class="hbp-eyebrow">Hotel booking software for travel businesses</span>
                <h1 id="hbp-hero-title" class="hbp-h1">Power Your Hotel Business with <em>B2B &amp; B2C</em> Booking Technology</h1>
                <p class="hbp-lead">Everything you need to launch, manage and grow your own hotel booking business. Give customers a direct booking experience, empower travel agents with a dedicated portal and manage your entire operation from one powerful dashboard.</p>

                <div class="hbp-actions">
                    <a href="{{ route('contact') }}#quote" class="hbp-btn hbp-btn--primary" data-cta="hero-quote">
                        Get a Software Quote
                        @include('partials._hbp-icon', ['n' => 'arrow'])
                    </a>
                    <a href="{{ route('demo') }}" class="hbp-btn hbp-btn--outline" data-cta="hero-demo">Explore Live Demo</a>
                </div>

                <div class="hbp-hero__note">
                    <span>Software licence, not hotel rooms</span>
                    <span>Full source code</span>
                    <span>No monthly subscription</span>
                </div>
            </div>

            {{-- Product ecosystem showcase --}}
            <div class="section-fade">
                <div class="hbp-hero__visual">
                    {{-- B2C website: real screenshot from the live demo --}}
                    <div class="hbp-frame">
                        <div class="hbp-frame__bar"><span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="hbp-frame__url">your-brand.com — Customer booking website</span></div>
                        <img src="{{ url('public/assets/img/product/b2c-search.webp') }}" width="1200" height="532" alt="HotelBookingPanel customer booking website with hotel search by destination, check-in, check-out and travellers" loading="eager" decoding="async">
                    </div>

                    {{-- Admin dashboard: real screenshot --}}
                    <div class="hbp-frame hbp-hero__float">
                        <div class="hbp-frame__bar"><span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="hbp-frame__url">Admin dashboard</span></div>
                        <img src="{{ url('public/assets/img/product/admin-dashboard.webp') }}" width="1400" height="665" alt="HotelBookingPanel admin dashboard with total bookings, revenue, customers, sales chart and bookings by service" loading="eager" decoding="async">
                    </div>
                </div>

                <div class="hbp-ecosys-labels" aria-label="Included workspaces">
                    <div><strong>B2C website</strong>Direct customer bookings</div>
                    <div><strong>B2B agent portal</strong>Bookings by travel agents</div>
                    <div><strong>Admin dashboard</strong>One place to run it all</div>
                </div>
            </div>

        </div>
    </div>
</section>
