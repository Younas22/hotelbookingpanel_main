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

                    {{-- Admin dashboard: illustrative --}}
                    <div class="hbp-frame hbp-hero__float" aria-label="Illustrative admin dashboard preview">
                        <div class="hbp-frame__bar"><span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="hbp-frame__url">Admin dashboard</span></div>
                        <div class="hbp-ui">
                            <div class="hbp-ui__side">
                                <b>Admin</b>
                                <span class="on">Dashboard</span><span>Hotels</span><span>Bookings</span><span>Agents</span><span>Payments</span>
                            </div>
                            <div class="hbp-ui__main">
                                <div class="hbp-ui__title">Recent bookings <span class="hbp-pill">Live</span></div>
                                <div class="hbp-ui__rows">
                                    <div class="hbp-ui__row"><span>Direct · Website</span><span class="hbp-pill hbp-pill--ok">Confirmed</span></div>
                                    <div class="hbp-ui__row"><span>Agent · B2B portal</span><span class="hbp-pill hbp-pill--ok">Confirmed</span></div>
                                    <div class="hbp-ui__row"><span>Direct · Website</span><span class="hbp-pill hbp-pill--wait">Pending</span></div>
                                    <div class="hbp-ui__row"><span>Agent · B2B portal</span><span class="hbp-pill hbp-pill--ok">Confirmed</span></div>
                                </div>
                            </div>
                        </div>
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
