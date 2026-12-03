{{-- HOTELBOOKINGPANEL — WHY CHOOSE --}}
@php
    $why = [
        ['layers',   'Complete hotel booking solution', 'Website, booking engine, customer accounts and admin panel in one product.'],
        ['users',    'B2B and B2C booking capabilities', 'Sell direct to travellers and through travel agents on one platform.'],
        ['code',     'Full source code ownership', 'You receive the complete, unencrypted Laravel codebase.'],
        ['palette',  'White-label branding', 'Your brand, logo and domain — no HotelBookingPanel branding for your users.'],
        ['layout',   'Centralized administration', 'Hotels, rates, bookings, customers and payments in one dashboard.'],
        ['settings', 'Flexible customization', 'Extend features and design yourself or with our development team.'],
        ['shield',   'Secure payment integration', 'Online payments processed through an established payment gateway.'],
        ['message',  'Professional technical support', 'Help with installation, configuration and technical questions.'],
    ];
@endphp
<section id="why" class="hbp hbp-section hbp-section--surface" aria-labelledby="hbp-why-title">
    <div class="hbp-container">
        <div class="hbp-head hbp-head--center section-fade">
            <span class="hbp-eyebrow">Why HotelBookingPanel</span>
            <h2 id="hbp-why-title" class="hbp-h2">Everything Your Business Needs to Own Its Booking Technology</h2>
        </div>
        <div class="hbp-grid hbp-grid--4">
            @foreach ($why as [$icon, $title, $text])
                <div class="hbp-card section-fade">
                    <span class="hbp-icon">@include('partials._hbp-icon', ['n' => $icon])</span>
                    <h3 class="hbp-h3">{{ $title }}</h3>
                    <p class="hbp-body">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
