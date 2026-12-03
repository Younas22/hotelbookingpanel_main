{{-- HOTELBOOKINGPANEL — FINAL CTA + FOOTER --}}
<section class="hbp hbp-section hbp-section--dark hbp-cta" aria-labelledby="hbp-cta-title">
    <div class="hbp-container section-fade">
        <span class="hbp-eyebrow">Get started</span>
        <h2 id="hbp-cta-title" class="hbp-h2">Ready to Launch Your Own Hotel Booking Platform?</h2>
        <p class="hbp-lead">Get the technology, tools and ownership you need to build your hotel booking business.</p>
        <div class="hbp-actions">
            <a href="{{ route('contact') }}#quote" class="hbp-btn hbp-btn--primary" data-cta="final-quote">Get a Software Quote</a>
            <a href="{{ route('demo') }}" class="hbp-btn hbp-btn--ghost-dark" data-cta="final-demo">Explore Live Demo</a>
        </div>
    </div>
</section>

<footer class="hbp-footer" role="contentinfo">
    <div class="hbp-container">
        <div class="hbp-footer__grid">
            <div class="hbp-footer__brand">
                <a href="{{ url('/') }}" aria-label="HotelBookingPanel home"><img class="hbp-footer__logo" src="{{ url('public/logo/logo-white.png') }}" alt="HotelBookingPanel" width="890" height="130" loading="lazy"></a>
                <p class="hbp-body">B2B &amp; B2C hotel booking software for travel agencies, tour operators, hotel businesses and travel entrepreneurs.</p>
                <ul class="hbp-mt-16">
                    <li><a href="mailto:sales@hotelbookingpanel.com">sales@hotelbookingpanel.com</a></li>
                    <li><a href="https://wa.me/12027043668" target="_blank" rel="noopener">WhatsApp: +1 202-704-3668</a></li>
                </ul>
            </div>
            <div>
                <h4>Product</h4>
                <ul>
                    <li><a href="{{ url('/') }}#b2c">B2C Booking Website</a></li>
                    <li><a href="{{ url('/') }}#b2b-portal">B2B Agent Portal</a></li>
                    <li><a href="{{ route('admin-panel') }}">Admin Dashboard</a></li>
                    <li><a href="{{ route('features') }}">Hotel Management</a></li>
                    <li><a href="{{ route('demo') }}">Live Demo</a></li>
                    <li><a href="{{ route('pricing') }}">Pricing</a></li>
                </ul>
            </div>
            <div>
                <h4>Company</h4>
                <ul>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('blogs.index') }}">Blog</a></li>
                    <li><a href="{{ route('how-it-works') }}">How It Works</a></li>
                </ul>
            </div>
            <div>
                <h4>Resources</h4>
                <ul>
                    <li><a href="{{ route('faq') }}">FAQs</a></li>
                    <li><a href="{{ route('contact') }}">Support</a></li>
                </ul>
            </div>
            <div>
                <h4>Legal</h4>
                <ul>
                    <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms-of-service') }}">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="hbp-footer__bottom">
            <span>&copy; {{ date('Y') }} HotelBookingPanel. All rights reserved.</span>
            <span>HotelBookingPanel sells hotel booking software. We do not sell hotel rooms.</span>
        </div>
    </div>
</footer>
