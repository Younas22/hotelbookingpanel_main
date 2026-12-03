{{-- HOTELBOOKINGPANEL — TECHNOLOGY & INTEGRATIONS (only verified items) --}}
<section id="technology" class="hbp hbp-section hbp-section--surface" aria-labelledby="hbp-tech-title">
    <div class="hbp-container">
        <div class="hbp-split">
            <div class="section-fade">
                <span class="hbp-eyebrow">Technology &amp; integrations</span>
                <h2 id="hbp-tech-title" class="hbp-h2">Built with Modern Technology and Integration Capabilities</h2>
                <p class="hbp-lead">A standard, well-documented stack that any PHP developer can work with — and that runs on ordinary shared, VPS or cloud hosting.</p>
            </div>
            <div class="section-fade">
                <div class="hbp-stack">
                    <span class="hbp-chip">Laravel 12 <small>PHP framework</small></span>
                    <span class="hbp-chip">PHP 8.2+</span>
                    <span class="hbp-chip">MySQL <small>database</small></span>
                    <span class="hbp-chip">Responsive web UI</span>
                    <span class="hbp-chip">Multi-language</span>
                    <span class="hbp-chip">Multi-currency</span>
                    <span class="hbp-chip">Online payment gateway integration</span>
                </div>
                <div class="hbp-grid hbp-grid--2 hbp-mt-32">
                    <div class="hbp-card hbp-card--flat">
                        <span class="hbp-icon">@include('partials._hbp-icon', ['n' => 'card'])</span>
                        <h3 class="hbp-h3">Payment gateways</h3>
                        <p class="hbp-body">Online payment is part of the checkout. Tell us which gateway you use and we will confirm support or quote the integration.</p>
                    </div>
                    <div class="hbp-card hbp-card--flat">
                        <span class="hbp-icon">@include('partials._hbp-icon', ['n' => 'layers'])</span>
                        <h3 class="hbp-h3">Hotel supplier APIs</h3>
                        <p class="hbp-body">Add worldwide hotel inventory from bed banks and hotel suppliers next to your own contracted hotels.</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="hotel-suppliers" class="hbp-suppliers section-fade">
            <div>
                <span class="hbp-eyebrow">Hotel supplier integrations</span>
                <h3 class="hbp-h3 hbp-mt-16">Connect global hotel inventory</h3>
                <p class="hbp-body">Hotel supplier APIs built into our TravelBookingPanel technology, so supplier hotels appear next to your own. Each supplier is activated with your own supplier account.</p>
            </div>
            <ul class="hbp-supplier-list">
                @foreach ([['webbeds', 'WebBeds'], ['hotelbeds', 'Hotelbeds'], ['agoda', 'Agoda']] as [$file, $label])
                    <li>
                        <img src="{{ url('public/assets/img/suppliers/' . $file . '.png') }}" width="225" height="225" alt="{{ $label }} logo" loading="lazy" decoding="async">
                        <span>{{ $label }}<small>Integrated</small></span>
                    </li>
                @endforeach
                @foreach (['TBO Hotels', 'RateHawk'] as $label)
                    <li class="is-text">
                        <span>{{ $label }}<small>On request</small></span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
