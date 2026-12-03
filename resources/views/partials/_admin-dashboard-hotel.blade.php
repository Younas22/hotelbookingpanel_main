{{-- HOTELBOOKINGPANEL — CENTRALIZED ADMIN DASHBOARD --}}
@php
    $admin = [
        ['building', 'Hotels, rooms & amenities', 'Add hotels, room types, photos and amenities.'],
        ['tag',      'Room pricing & seasonal rates', 'Base prices plus date-range rates for peak periods.'],
        ['calendar', 'Availability', 'Control which rooms can be sold, and when.'],
        ['layers',   'Reservations & bookings', 'View, confirm, modify or cancel bookings from every channel.'],
        ['users',    'Customers & agents', 'Customer profiles and travel agent accounts in one place.'],
        ['card',     'Payment tracking', 'See paid, pending and refunded bookings.'],
        ['star',     'Coupons', 'Discount codes with expiry dates and usage limits.'],
        ['chart',    'Revenue reports & analytics', 'Revenue, booking trends and performance reports.'],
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
                <div class="hbp-frame" aria-label="Illustrative admin dashboard preview">
                    <div class="hbp-frame__bar"><span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="hbp-frame__url">your-brand.com/admin/dashboard</span></div>
                    <div class="hbp-ui hbp-ui--lg">
                        <div class="hbp-ui__side"><b>Admin panel</b><span class="on">Dashboard</span><span>Hotels</span><span>Rooms &amp; rates</span><span>Bookings</span><span>Customers</span><span>Agents</span><span>Payments</span><span>Coupons</span><span>Reports</span></div>
                        <div class="hbp-ui__main">
                            <div class="hbp-ui__title">Dashboard overview <span class="hbp-pill">This month</span></div>
                            <div class="hbp-ui__tiles">
                                <div class="hbp-ui__tile"><small>Revenue</small><b>Report</b></div>
                                <div class="hbp-ui__tile"><small>Bookings</small><b>By channel</b></div>
                                <div class="hbp-ui__tile"><small>Payments</small><b>Status</b></div>
                            </div>
                            <div class="hbp-ui__bars" aria-hidden="true"><i class="h40"></i><i class="h55"></i><i class="h45"></i><i class="h70"></i><i class="h60"></i><i class="h85 on"></i></div>
                            <div class="hbp-ui__rows">
                                <div class="hbp-ui__row"><span>New booking · Website</span><span class="hbp-pill hbp-pill--ok">Paid</span></div>
                                <div class="hbp-ui__row"><span>New booking · Agent portal</span><span class="hbp-pill hbp-pill--wait">Pending</span></div>
                                <div class="hbp-ui__row"><span>Seasonal rate updated</span><span class="hbp-pill">Rates</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="hbp-caption"><span class="hbp-illus">Illustrative preview. Explore the real admin panel in the live demo.</span></p>
            </div>
        </div>
    </div>
</section>
