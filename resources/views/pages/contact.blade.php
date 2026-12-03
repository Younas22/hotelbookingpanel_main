@extends('layouts.public')

@php
    $businessTypes = ['Travel Agency', 'Tour Operator', 'Hotel Business', 'Travel Entrepreneur', 'Other'];
    $solutions     = ['B2C Hotel Booking Software', 'B2B Agent Portal', 'Complete B2B + B2C Platform', 'Custom Software Solution'];
    $waSales       = 'https://wa.me/12027043668?text=Hi%2C%20I%27d%20like%20to%20talk%20to%20sales%20about%20HotelBookingPanel.';
@endphp

@section('content')
<section class="hbp hbp-section" aria-labelledby="hbp-contact-title">
    <div class="hbp-container">
        <div class="hbp-split">

            {{-- Left: context --}}
            <div class="section-fade">
                <span class="hbp-eyebrow">Get a software quote</span>
                <h1 id="hbp-contact-title" class="hbp-h1">Tell Us About Your Hotel Booking Business</h1>
                <p class="hbp-lead">Share what you want to launch — a B2C booking website, a B2B agent portal or both — and we will send a quote with scope, price and timeline.</p>

                <ul class="hbp-checks">
                    <li>We reply by email, usually within a few hours.</li>
                    <li>Quotes confirm exactly which panels and services are included.</li>
                    <li>Custom features and integrations are quoted separately.</li>
                </ul>

                <div class="hbp-grid hbp-grid--2 hbp-mt-32">
                    <a class="hbp-card" href="mailto:sales@hotelbookingpanel.com">
                        <span class="hbp-icon">@include('partials._hbp-icon', ['n' => 'message'])</span>
                        <h2 class="hbp-h3">Email sales</h2>
                        <p class="hbp-body">sales@hotelbookingpanel.com</p>
                    </a>
                    <a class="hbp-card" href="{{ $waSales }}" target="_blank" rel="noopener" data-cta="contact-sales">
                        <span class="hbp-icon">@include('partials._hbp-icon', ['n' => 'users'])</span>
                        <h2 class="hbp-h3">Talk to Sales</h2>
                        <p class="hbp-body">WhatsApp +1 202-704-3668</p>
                    </a>
                </div>

                <p class="hbp-small hbp-mt-32">Prefer to look first? <a class="hbp-link" href="{{ route('demo') }}">Explore the live demo</a></p>
            </div>

            {{-- Right: quote form --}}
            <div id="quote" class="hbp-card hbp-card--flat section-fade">
                <h2 class="hbp-h3">Request a Software Quote</h2>
                <p class="hbp-body">Fields marked <span class="text-red-600">*</span> are required.</p>

                @if ($errors->any())
                    <div class="hbp-alert hbp-alert--err hbp-mt-16" role="alert">
                        <strong>Please check the highlighted fields.</strong>
                        <ul class="mt-1 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="contactForm" action="{{ route('demo.store') }}" method="POST" class="hbp-form hbp-mt-16" novalidate>
                    @csrf
                    <div class="hbp-form__row">
                        <div class="hbp-field">
                            <label for="cf_name">Full Name <span>*</span></label>
                            <input type="text" id="cf_name" name="name" value="{{ old('name') }}" class="hbp-input @error('name') is-invalid @enderror" autocomplete="name" required maxlength="255">
                            @error('name')<span class="hbp-field__err">{{ $message }}</span>@enderror
                        </div>
                        <div class="hbp-field">
                            <label for="cf_email">Business Email <span>*</span></label>
                            <input type="email" id="cf_email" name="email" value="{{ old('email') }}" class="hbp-input @error('email') is-invalid @enderror" autocomplete="email" required maxlength="255">
                            @error('email')<span class="hbp-field__err">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="hbp-form__row">
                        <div class="hbp-field">
                            <label for="cf_country">Country <span>*</span></label>
                            <select id="cf_country" name="country" class="hbp-input @error('country') is-invalid @enderror" required>
                                <option value="">Select your country…</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->name }}" @selected(old('country') === $country->name)>{{ $country->name }}</option>
                                @endforeach
                            </select>
                            @error('country')<span class="hbp-field__err">{{ $message }}</span>@enderror
                        </div>
                        <div class="hbp-field">
                            <label for="cf_company">Company <small class="text-slate-500 font-normal">(optional)</small></label>
                            <input type="text" id="cf_company" name="company" value="{{ old('company') }}" class="hbp-input" autocomplete="organization" maxlength="255">
                        </div>
                    </div>

                    <div class="hbp-form__row">
                        <div class="hbp-field">
                            <label for="cf_business_type">Business Type <span>*</span></label>
                            <select id="cf_business_type" name="business_type" class="hbp-input @error('business_type') is-invalid @enderror" required>
                                <option value="">Select…</option>
                                @foreach ($businessTypes as $opt)
                                    <option value="{{ $opt }}" @selected(old('business_type') === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('business_type')<span class="hbp-field__err">{{ $message }}</span>@enderror
                        </div>
                        <div class="hbp-field">
                            <label for="cf_solution">Interested Solution <span>*</span></label>
                            <select id="cf_solution" name="interested_solution" class="hbp-input @error('interested_solution') is-invalid @enderror" required>
                                <option value="">Select…</option>
                                @foreach ($solutions as $opt)
                                    <option value="{{ $opt }}" @selected(old('interested_solution', request('solution')) === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('interested_solution')<span class="hbp-field__err">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="hbp-field">
                        <label for="cf_whatsapp">WhatsApp / Phone <small class="text-slate-500 font-normal">(optional)</small></label>
                        <input type="tel" id="cf_whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" class="hbp-input" autocomplete="tel" maxlength="50">
                    </div>

                    <div class="hbp-field">
                        <label for="cf_message">Message</label>
                        <textarea id="cf_message" name="message" rows="4" class="hbp-input @error('message') is-invalid @enderror" maxlength="2000" placeholder="Tell us about your business, target markets and the features you need…">{{ old('message') }}</textarea>
                        @error('message')<span class="hbp-field__err">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" id="cfSubmitBtn" class="hbp-btn hbp-btn--primary hbp-btn--block">
                        <span>Get a Software Quote</span>
                    </button>
                    <p class="hbp-small">By submitting, you agree to be contacted about your request. See our <a class="hbp-link" href="{{ route('privacy-policy') }}">Privacy Policy</a>.</p>
                </form>
            </div>

        </div>
    </div>
</section>

@include('partials._faq-hotel')
@include('partials._footer-hotel')
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('contactForm');
    if (!form) return;
    form.addEventListener('submit', function (e) {
        var firstBad = null;
        form.querySelectorAll('[required]').forEach(function (el) {
            var ok = el.value.trim() !== '' && (el.type !== 'email' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value.trim()));
            el.classList.toggle('is-invalid', !ok);
            if (!ok && !firstBad) firstBad = el;
        });
        if (firstBad) { e.preventDefault(); firstBad.focus(); return; }
        var btn = document.getElementById('cfSubmitBtn');
        if (btn) { btn.disabled = true; btn.querySelector('span').textContent = 'Sending…'; }
    });
})();
</script>
@endpush
