{{-- HOTELBOOKINGPANEL — CENTRALIZED ADMIN DASHBOARD --}}
@php
    $admin = [
        ['chart',    'Dashboard & analytics', 'Bookings, revenue, customers, sales trend and bookings by service.'],
        ['building', 'Hotels, rooms & rates', 'Hotels, room types, amenities, pricing and availability.'],
        ['layers',   'Bookings', 'View, confirm, modify or cancel bookings from the website and agents.'],
        ['globe',    'Hotel suppliers', 'Manage supplier connections such as WebBeds from the admin panel.'],
        ['users',    'Customers & agents', 'Customer profiles and travel agent accounts in one place.'],
        ['message',  'Support tickets & messages', 'Answer customer and agent tickets and enquiries.'],
        ['card',     'Payments & currencies', 'Payment status per booking and multiple display currencies.'],
        ['file',     'Content & languages', 'Edit website content and manage interface languages.'],
    ];
@endphp
<section id="admin-dashboard" class="hbp hbp-section hbp-section--surface" aria-labelledby="hbp-admin-title">
    <div class="hbp-container">
        <div class="hbp-head section-fade">
            <span class="hbp-eyebrow">Centralized administration</span>
            <h2 id="hbp-admin-title" class="hbp-h2">Manage Your Entire Hotel Booking Business from One Dashboard</h2>
            <p class="hbp-lead">Direct bookings and agent bookings arrive in the same place. Your team manages inventory, rates, people and money without switching tools.</p>
        </div>

        <div class="hbp-split">
            <div class="section-fade">
                <div class="hbp-feats">
                    @foreach ($admin as [$icon, $title, $text])
                        <div class="hbp-feat">
                            <span class="hbp-icon">@include('partials._hbp-icon', ['n' => $icon])</span>
                            <div><b>{{ $title }}</b><p>{{ $text }}</p></div>
                        </div>
                    @endforeach
                </div>
                <div class="hbp-actions">
                    <a href="{{ route('demo') }}#demo-admin" class="hbp-btn hbp-btn--primary" data-cta="admin-demo">Open Admin Demo</a>
                    <a href="{{ route('admin-panel') }}" class="hbp-btn hbp-btn--outline">Admin Panel Overview</a>
                </div>
            </div>

            <div class="section-fade">
                <figure class="m-0">
                    <div class="hbp-frame">
                        <div class="hbp-frame__bar"><span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="hbp-frame__url">your-brand.com/admin/dashboard</span></div>
                        <img src="{{ url('public/assets/img/product/admin-dashboard.webp') }}" width="1400" height="665" alt="Admin dashboard with total bookings, visa requests, revenue, customers, sales performance chart and bookings by service" loading="lazy" decoding="async">
                    </div>
                    <figcaption class="hbp-caption"><strong>Admin dashboard</strong><span>From the live demo</span></figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>
