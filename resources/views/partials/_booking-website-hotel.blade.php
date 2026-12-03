{{-- HOTELBOOKINGPANEL — HOTEL BOOKING ENGINE (B2C) --}}
@php
    $engine = [
        ['search',       'Hotel search',            'Search by destination, dates, travellers and nationality.'],
        ['building',     'Hotel listings',          'Results with photos, star rating, amenities and starting price.'],
        ['file',         'Hotel details',           'Gallery, location, booking summary and property information.'],
        ['bed',          'Room selection',          'Room types with occupancy and pricing for the chosen dates.'],
        ['calendar',     'Availability management', 'Room availability managed from the admin panel.'],
        ['card',         'Checkout & online payment','Guest details, booking checkout and online payment.'],
        ['check-circle', 'Reservation confirmation','Booking confirmation for the guest and your team.'],
        ['user',         'Customer booking management','Customer accounts and booking tracking.'],
    ];
@endphp
<section id="booking-engine" class="hbp hbp-section hbp-section--surface" aria-labelledby="hbp-engine-title">
    <div class="hbp-container">
        <div class="hbp-split">
            <div class="section-fade">
                <span class="hbp-eyebrow">B2C booking engine</span>
                <h2 id="hbp-engine-title" class="hbp-h2">A Complete Hotel Booking Engine Built for Growth</h2>
                <p class="hbp-lead">The full direct-booking journey is already built — from the first search to the confirmed reservation — and runs under your own domain and brand.</p>
                <div class="hbp-feats">
                    @foreach ($engine as [$icon, $title, $text])
                        <div class="hbp-feat">
                            <span class="hbp-icon">@include('partials._hbp-icon', ['n' => $icon])</span>
                            <div><b>{{ $title }}</b><p>{{ $text }}</p></div>
                        </div>
                    @endforeach
                </div>
                <div class="hbp-actions">
                    <a href="https://demo.hotelbookingpanel.com" target="_blank" rel="noopener" class="hbp-btn hbp-btn--primary" data-cta="engine-demo">Open Customer Website Demo</a>
                    <a href="{{ route('contact') }}#quote" class="hbp-btn hbp-btn--outline" data-cta="engine-quote">Get a Software Quote</a>
                </div>
            </div>

            <div class="hbp-shots section-fade">
                <figure class="m-0">
                    <div class="hbp-frame">
                        <div class="hbp-frame__bar"><span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="hbp-frame__url">your-brand.com/hotel/details</span></div>
                        <img src="{{ url('public/assets/img/product/b2c-hotel-details.webp') }}" width="1200" height="532" alt="Hotel details page with photo gallery, star rating, address and booking summary with dates and price" loading="lazy" decoding="async">
                    </div>
                    <figcaption class="hbp-caption"><strong>Hotel details &amp; booking summary</strong><span>From the live demo</span></figcaption>
                </figure>
                <div class="hbp-shots__pair">
                    <figure class="m-0">
                        <div class="hbp-frame"><img src="{{ url('public/assets/img/product/b2c-search.webp') }}" width="1200" height="532" alt="Hotel search form on the customer website" loading="lazy" decoding="async"></div>
                        <figcaption class="hbp-caption"><strong>Hotel search</strong></figcaption>
                    </figure>
                    <figure class="m-0">
                        <div class="hbp-frame"><img src="{{ url('public/assets/img/product/b2c-hotels.webp') }}" width="1200" height="532" alt="Hotel listing cards with amenities and prices" loading="lazy" decoding="async"></div>
                        <figcaption class="hbp-caption"><strong>Hotel listings</strong></figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </div>
</section>
