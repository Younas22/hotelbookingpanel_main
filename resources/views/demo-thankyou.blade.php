@extends('layouts.public', ['seo' => [
    'title'       => 'Thank You — HotelBookingPanel',
    'description' => 'Your software quote request has been received.',
    'canonical'   => url('/demo-thankyou'),
]])

@push('styles')
<meta name="robots" content="noindex, nofollow">
@endpush

@section('content')
<section class="hbp hbp-section" aria-labelledby="hbp-ty-title">
    <div class="hbp-container">
        <div class="hbp-head hbp-head--center">
            <span class="hbp-icon">@include('partials._hbp-icon', ['n' => 'check-circle'])</span>
            <span class="hbp-eyebrow">Request received</span>
            <h1 id="hbp-ty-title" class="hbp-h2">Thank you — we'll be in touch soon.</h1>
            <p class="hbp-lead">Our team reviews every request personally and usually replies within a few business hours.</p>
        </div>

        <ol class="hbp-steps list-none m-0 p-0">
            <li class="hbp-step"><h2 class="hbp-h3">We review your request</h2><p class="hbp-body">We look at your business type and the solution you are interested in.</p></li>
            <li class="hbp-step"><h2 class="hbp-h3">We send your quote</h2><p class="hbp-body">Scope, included panels, price and timeline — in writing.</p></li>
            <li class="hbp-step"><h2 class="hbp-h3">Optional walkthrough</h2><p class="hbp-body">If you like, we walk you through the demo on a call.</p></li>
            <li class="hbp-step"><h2 class="hbp-h3">No obligation</h2><p class="hbp-body">Take your time to decide. No pressure.</p></li>
        </ol>

        <div class="hbp-actions hbp-cta">
            <a href="{{ route('demo') }}" class="hbp-btn hbp-btn--primary">Explore the Live Demo</a>
            <a href="https://wa.me/12027043668?text=Hi%2C%20I%20just%20requested%20a%20HotelBookingPanel%20software%20quote." target="_blank" rel="noopener" class="hbp-btn hbp-btn--wa">Chat on WhatsApp</a>
            <a href="{{ url('/') }}" class="hbp-btn hbp-btn--outline">Back to Home</a>
        </div>
    </div>
</section>
@include('partials._footer-hotel')
@endsection

@if (session('lead_submitted'))
@push('scripts')
<script>
    /* Fires only after a successful, validated form submission (session flash) — not on page visits or button clicks. */
    if (window.hbpTrack) window.hbpTrack('quote_submitted', { form_id: 'software_quote' });
</script>
@endpush
@endif
