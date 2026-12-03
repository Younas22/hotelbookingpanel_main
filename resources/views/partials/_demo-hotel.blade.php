{{-- HOTELBOOKINGPANEL — PRODUCT DEMO --}}
<section id="demo" class="hbp hbp-section hbp-section--surface" aria-labelledby="hbp-demo-title">
    <div class="hbp-container">
        <div class="hbp-head hbp-head--center section-fade">
            <span class="hbp-eyebrow">Live demo</span>
            <h2 id="hbp-demo-title" class="hbp-h2">Explore the Software Before You Buy</h2>
            <p class="hbp-lead">Open the working system and see each workspace for yourself. No sales call required.</p>
        </div>

        <div class="hbp-grid hbp-grid--3">
            {{-- B2C demo --}}
            <article id="demo-b2c" class="hbp-card hbp-demo section-fade">
                <div class="hbp-demo__preview">
                    <img src="{{ url('public/assets/img/product/b2c-search.webp') }}" width="1200" height="532" alt="Customer booking website demo homepage with hotel search" loading="lazy" decoding="async">
                </div>
                <div class="hbp-demo__body">
                    <span class="hbp-tag">B2C</span>
                    <h3 class="hbp-h3 hbp-mt-16">Customer Booking Website Demo</h3>
                    <p class="hbp-body">Search hotels, compare properties, open hotel details and go through the booking flow your customers will use.</p>
                    <div class="hbp-actions">
                        <a href="https://demo.hotelbookingpanel.com" target="_blank" rel="noopener" class="hbp-btn hbp-btn--primary hbp-btn--block" data-cta="demo-b2c">View Website Demo</a>
                    </div>
                </div>
            </article>

            {{-- B2B demo (no public credentials — on request) --}}
            <article id="demo-b2b" class="hbp-card hbp-demo section-fade">
                <div class="hbp-demo__preview" aria-label="Illustrative agent portal preview">
                    <div class="hbp-ui">
                        <div class="hbp-ui__side"><b>Agent</b><span class="on">Dashboard</span><span>Search</span><span>Bookings</span></div>
                        <div class="hbp-ui__main">
                            <div class="hbp-ui__title">Agent dashboard</div>
                            <div class="hbp-ui__rows">
                                <div class="hbp-ui__row"><span>Client booking</span><span class="hbp-pill hbp-pill--ok">Confirmed</span></div>
                                <div class="hbp-ui__row"><span>Client booking</span><span class="hbp-pill hbp-pill--wait">Pending</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hbp-demo__body">
                    <span class="hbp-tag hbp-tag--dark">B2B</span>
                    <h3 class="hbp-h3 hbp-mt-16">B2B Travel Agent Portal Demo</h3>
                    <p class="hbp-body">See how agents log in, search hotels and manage bookings for their clients. Agent demo access is provided on request so we can walk you through it.</p>
                    <div class="hbp-actions">
                        <a href="{{ route('contact') }}#quote" class="hbp-btn hbp-btn--primary hbp-btn--block" data-cta="demo-b2b">Request Agent Demo Access</a>
                    </div>
                </div>
            </article>

            {{-- Admin demo --}}
            <article id="demo-admin" class="hbp-card hbp-demo section-fade">
                <div class="hbp-demo__preview" aria-label="Illustrative admin dashboard preview">
                    <div class="hbp-ui">
                        <div class="hbp-ui__side"><b>Admin</b><span class="on">Dashboard</span><span>Hotels</span><span>Bookings</span><span>Reports</span></div>
                        <div class="hbp-ui__main">
                            <div class="hbp-ui__title">Overview</div>
                            <div class="hbp-ui__bars" aria-hidden="true"><i class="h40"></i><i class="h60"></i><i class="h50"></i><i class="h85 on"></i></div>
                        </div>
                    </div>
                </div>
                <div class="hbp-demo__body">
                    <span class="hbp-tag hbp-tag--muted">Admin</span>
                    <h3 class="hbp-h3 hbp-mt-16">Admin Dashboard Demo</h3>
                    <p class="hbp-body">Explore hotel and room management, reservations, customers, reports and settings.</p>
                    <div class="hbp-creds">
                        <span>Email: <code>admin@hotelbookingpanel.com</code></span>
                        <span>Password: <code>password</code></span>
                    </div>
                    <div class="hbp-actions">
                        <a href="https://demo.hotelbookingpanel.com/login" target="_blank" rel="noopener" class="hbp-btn hbp-btn--primary hbp-btn--block" data-cta="demo-admin">Open Admin Demo</a>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>
