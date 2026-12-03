{{-- HOTELBOOKINGPANEL — FAQ (+ FAQPage structured data) --}}
@php
    $faqs = [
        ['What is HotelBookingPanel?',
         'HotelBookingPanel is hotel booking software. Travel agencies, tour operators, hotel businesses and travel entrepreneurs buy it to launch and run their own branded hotel booking platform, with a customer booking website, a travel agent portal and an admin dashboard.'],
        ['Is this hotel booking software or a hotel reservation service?',
         'It is software. We do not sell hotel rooms or take reservations. We provide the technology that lets your business sell hotel stays under your own brand.'],
        ['Can I launch my own hotel booking website?',
         'Yes. You install HotelBookingPanel on your own hosting and domain, add your hotels, rooms and rates, and your customers book directly on your website.'],
        ['Does the software support B2B and B2C bookings?',
         'Yes. Travellers book directly on your B2C website, and travel agents use a separate agent login to book on behalf of their clients. Both channels are managed from the same admin dashboard.'],
        ['Is a travel agent portal included?',
         'Yes, the platform includes a B2B agent portal with agent accounts, a prepaid wallet with top-up requests, an agent fee on flight prices, booking for clients, booking history and support tickets. Try it in the live demo with agent@hotelbookingpanel.com / demoagent. Your written quote confirms whether the portal is part of your package or an add-on.'],
        ['Can I customize the branding?',
         'Yes. The system is fully white-label: your logo, colours, content and domain. Your customers and agents never see HotelBookingPanel branding.'],
        ['Do I receive the complete source code?',
         'Yes. You receive the full Laravel source code, unencrypted, so you or any Laravel developer can modify and extend it.'],
        ['Are there monthly subscription fees?',
         'No. HotelBookingPanel is sold as a one-time licence. There is no monthly software subscription and no per-booking commission. Your own hosting, domain and payment gateway fees are paid to those providers.'],
        ['Which payment gateways are supported?',
         'Online payment is part of the checkout. Share the gateway you plan to use and we will confirm whether it is supported out of the box or quote the integration.'],
        ['Can I integrate external hotel APIs?',
         'Yes. WebBeds, Hotelbeds and Agoda are integrated, so you can sell their hotel inventory next to your own hotels. TBO Hotels and RateHawk are available on request. Each supplier is activated with your own supplier account; other suppliers can be added as custom development.'],
        ['Is installation assistance available?',
         'Yes. Installation assistance is included. A standard shared, VPS or cloud hosting plan with PHP and MySQL is enough, and most standard installations are live within 24 hours of purchase.'],
        ['What technical support is included?',
         'Every purchase includes technical support for installation, configuration and general technical questions, plus lifetime updates to the product.'],
        ['Can additional features be developed?',
         'Yes. Our team can build custom features, design changes and integrations. These are quoted separately based on your requirements.'],
    ];
@endphp
<section id="faq" class="hbp hbp-section" aria-labelledby="hbp-faq-title">
    <div class="hbp-container">
        <div class="hbp-head hbp-head--center section-fade">
            <span class="hbp-eyebrow">FAQ</span>
            <h2 id="hbp-faq-title" class="hbp-h2">Frequently Asked Questions</h2>
            <p class="hbp-lead">Can't find your answer? <a class="hbp-link" href="{{ route('contact') }}#quote">Ask our team</a>.</p>
        </div>
        <div class="hbp-faq section-fade">
            @foreach ($faqs as $i => [$q, $a])
                <details @if($i === 0) open @endif>
                    <summary>{{ $q }}</summary>
                    <p>{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@php
    $faqLd = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
        ], $faqs),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($faqLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
