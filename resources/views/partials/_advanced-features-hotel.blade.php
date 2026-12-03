{{-- HOTELBOOKINGPANEL — HOTEL MANAGEMENT FEATURE GRID --}}
@php
    $ops = [
        ['building', 'Property & hotel management', 'Hotel profiles, photos, location, star rating and amenities.'],
        ['bed',      'Room & inventory management', 'Room types with capacity, photos and per-night pricing.'],
        ['calendar', 'Availability calendar', 'Open or close dates and keep inventory accurate.'],
        ['tag',      'Pricing & seasonal rates', 'Override base rates for any date range.'],
        ['layers',   'Reservation management', 'Full booking lifecycle from confirmation to check-out.'],
        ['bell',     'Booking notifications', 'Confirmation emails to guests and alerts for your team.'],
        ['users',    'Customer management', 'Customer accounts with booking history.'],
        ['card',     'Payment management', 'Online payments and payment status per booking.'],
        ['star',     'Coupons & promotions', 'Percentage or fixed discounts with limits and expiry.'],
        ['globe',    'Multi-language & multi-currency', 'Multiple interface languages and display currencies.'],
        ['chart',    'Reports & analytics', 'Revenue and booking reports for decisions and accounting.'],
        ['shield',   'Self-hosted & secure', 'Runs on your own server and domain under your SSL certificate.'],
    ];
@endphp
<section id="hotel-management" class="hbp hbp-section" aria-labelledby="hbp-ops-title">
    <div class="hbp-container">
        <div class="hbp-head hbp-head--center section-fade">
            <span class="hbp-eyebrow">Hotel management features</span>
            <h2 id="hbp-ops-title" class="hbp-h2">Complete Control Over Your Hotel Operations</h2>
            <p class="hbp-lead">The day-to-day tools your team needs to keep inventory, prices and reservations accurate across every channel.</p>
        </div>
        <div class="hbp-grid hbp-grid--4">
            @foreach ($ops as [$icon, $title, $text])
                <div class="hbp-card section-fade">
                    <span class="hbp-icon">@include('partials._hbp-icon', ['n' => $icon])</span>
                    <h3 class="hbp-h3">{{ $title }}</h3>
                    <p class="hbp-body">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
