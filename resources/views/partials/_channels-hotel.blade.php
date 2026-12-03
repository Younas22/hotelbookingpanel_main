{{-- HOTELBOOKINGPANEL — TWO SALES CHANNELS (B2C + B2B) --}}
<section class="hbp hbp-section hbp-section--surface" aria-labelledby="hbp-channels-title">
    <div class="hbp-container">
        <div class="hbp-head hbp-head--center section-fade">
            <span class="hbp-eyebrow">Two booking channels</span>
            <h2 id="hbp-channels-title" class="hbp-h2">One Platform. Two Powerful Sales Channels.</h2>
            <p class="hbp-lead">Sell hotel stays directly to travellers through your own branded website, and distribute the same inventory through travel agents — managed from one system.</p>
        </div>

        <div class="hbp-grid hbp-grid--2">
            {{-- B2C --}}
            <article id="b2c" class="hbp-card hbp-channel section-fade">
                <div class="hbp-channel__top">
                    <span class="hbp-icon">@include('partials._hbp-icon', ['n' => 'user'])</span>
                    <span class="hbp-tag">B2C</span>
                </div>
                <h3 class="hbp-h3">Direct Hotel Bookings</h3>
                <p class="hbp-body">Launch your own branded hotel booking website where customers can:</p>
                <ul class="hbp-checks hbp-checks--2col">
                    <li>Search hotels</li>
                    <li>Browse available properties</li>
                    <li>View hotel and room details</li>
                    <li>Check availability</li>
                    <li>Complete reservations</li>
                    <li>Pay online</li>
                    <li>Manage and track their bookings</li>
                </ul>
                <div class="hbp-actions">
                    <a href="{{ route('demo') }}#demo-b2c" class="hbp-btn hbp-btn--outline">Explore B2C Booking Experience @include('partials._hbp-icon', ['n' => 'arrow'])</a>
                </div>
            </article>

            {{-- B2B --}}
            <article id="b2b" class="hbp-card hbp-channel section-fade">
                <div class="hbp-channel__top">
                    <span class="hbp-icon">@include('partials._hbp-icon', ['n' => 'briefcase'])</span>
                    <span class="hbp-tag hbp-tag--dark">B2B</span>
                </div>
                <h3 class="hbp-h3">Travel Agent Portal</h3>
                <p class="hbp-body">Give travel agencies and agents a dedicated booking workspace on your platform:</p>
                <ul class="hbp-checks hbp-checks--2col">
                    <li>Agent login and dashboard</li>
                    <li>Hotel search and booking</li>
                    <li>Agent booking management</li>
                    <li>Booking history</li>
                </ul>
                <p class="hbp-small hbp-mt-16">Agent pricing rules and commercial tools are scoped per project — our team will confirm what is included in your quote.</p>
                <div class="hbp-actions">
                    <a href="{{ route('demo') }}#demo-b2b" class="hbp-btn hbp-btn--outline">Explore B2B Agent Experience @include('partials._hbp-icon', ['n' => 'arrow'])</a>
                </div>
            </article>
        </div>
    </div>
</section>
