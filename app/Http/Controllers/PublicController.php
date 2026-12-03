<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Country;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $countries = Country::orderBy('name')->get();

        $seo = [
            'title'       => 'Hotel Booking Software | B2B & B2C Hotel Booking Platform',
            'description' => 'Launch your own B2B and B2C hotel booking business with HotelBookingPanel. Get white-label hotel booking software, a travel agent portal, admin dashboard and full source code ownership.',
            'canonical'   => url('/'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/img/product/b2c-search.webp'),
            'twitter_card'=> 'summary_large_image',
            'schema'      => [
                '@context' => 'https://schema.org',
                '@graph'   => [
                    [
                        '@type' => 'Organization',
                        'name'  => 'HotelBookingPanel',
                        'url'   => url('/'),
                        'logo'  => url('public/logo/logo-white.png'),
                        'email' => 'sales@hotelbookingpanel.com',
                    ],
                    [
                        '@type'               => 'SoftwareApplication',
                        'name'                => 'HotelBookingPanel',
                        'applicationCategory' => 'BusinessApplication',
                        'operatingSystem'     => 'Web',
                        'description'         => 'White-label B2B and B2C hotel booking software with a customer booking website, travel agent portal, admin dashboard and full source code.',
                        'url'                 => url('/'),
                        'offers'              => [
                            '@type'         => 'Offer',
                            'price'         => '5999',
                            'priceCurrency' => 'USD',
                            'description'   => 'Complete Package — one-time licence',
                        ],
                    ],
                ],
            ],
        ];

        return view('home', compact('countries', 'seo'));
    }

    public function features()
    {
        $seo = [
            'title'       => 'Hotel Booking Software Features — B2C, B2B & Admin | HotelBookingPanel',
            'description' => 'Explore HotelBookingPanel features: B2C hotel booking engine, B2B travel agent portal, admin dashboard, hotel and room management, rates, payments and reports.',
            'canonical'   => route('features'),
            'og_type'     => 'website',
            'og_image'    => url('public/logo/favicon.png'),
            'twitter_card'=> 'summary',
        ];
        return view('pages.features', compact('seo'));
    }

    public function pricing()
    {
        $seo = [
            'title'       => 'Hotel Booking Software Pricing — One-Time Licence | HotelBookingPanel',
            'description' => 'One-time license. Own your hotel booking software forever. No monthly fees, no commissions, full source code included.',
            'canonical'   => route('pricing'),
            'og_type'     => 'website',
            'og_image'    => url('public/logo/favicon.png'),
            'twitter_card'=> 'summary',
        ];
        return view('pages.pricing', compact('seo'));
    }

    public function demo()
    {
        $seo = [
            'title'       => 'Live Demo — Hotel Booking Website, Agent Portal & Admin | HotelBookingPanel',
            'description' => 'Explore the HotelBookingPanel live demo: customer booking website, B2B travel agent portal and admin dashboard. Try the software before you buy.',
            'canonical'   => route('demo'),
            'og_type'     => 'website',
            'og_image'    => url('public/logo/favicon.png'),
            'twitter_card'=> 'summary',
        ];
        return view('pages.demo', compact('seo'));
    }

    public function voiceSearch()
    {
        $seo = [
            'title'       => 'Voice Search Booking — HotelBookingPanel',
            'description' => 'Let guests book hotel rooms by speaking naturally. HotelBookingPanel\'s AI voice search understands destination, check-in, check-out, and room preference instantly.',
            'canonical'   => route('voice-search'),
            'og_type'     => 'website',
            'og_image'    => url('public/logo/favicon.png'),
            'twitter_card'=> 'summary',
        ];
        return view('pages.voice-search', compact('seo'));
    }

    public function aiAgent()
    {
        $seo = [
            'title'       => 'AI Voice Call Agent — HotelBookingPanel',
            'description' => 'Your AI front-desk agent answers every call 24/7, collects guest details, quotes room rates, checks availability, and confirms bookings automatically.',
            'canonical'   => route('ai-agent'),
            'og_type'     => 'website',
            'og_image'    => url('public/logo/favicon.png'),
            'twitter_card'=> 'summary',
        ];
        return view('pages.ai-agent', compact('seo'));
    }

    public function adminPanel()
    {
        $seo = [
            'title'       => 'Hotel Booking Admin Dashboard | HotelBookingPanel',
            'description' => 'Manage hotels, rooms, seasonal rates, availability, reservations, customers, agents, payments, coupons and reports from one white-label admin dashboard.',
            'canonical'   => route('admin-panel'),
            'og_type'     => 'website',
            'og_image'    => url('public/logo/favicon.png'),
            'twitter_card'=> 'summary',
        ];
        return view('pages.admin-panel', compact('seo'));
    }

    public function howItWorks()
    {
        $seo = [
            'title'       => 'How It Works — Launch Your Hotel Booking Business | HotelBookingPanel',
            'description' => 'Choose your package, configure your brand, deploy on your hosting and start managing direct and agent hotel bookings with HotelBookingPanel.',
            'canonical'   => route('how-it-works'),
            'og_type'     => 'website',
            'og_image'    => url('public/logo/favicon.png'),
            'twitter_card'=> 'summary',
        ];
        return view('pages.how-it-works', compact('seo'));
    }

    public function faq()
    {
        $seo = [
            'title'       => 'FAQ — HotelBookingPanel',
            'description' => 'Answers about HotelBookingPanel hotel booking software: B2B and B2C bookings, agent portal, source code, licensing, payments, installation and support.',
            'canonical'   => route('faq'),
            'og_type'     => 'website',
            'og_image'    => url('public/logo/favicon.png'),
            'twitter_card'=> 'summary',
        ];
        return view('pages.faq', compact('seo'));
    }

    public function contact()
    {
        $countries = Country::orderBy('name')->get();
        $seo = [
            'title'       => 'Get a Software Quote — HotelBookingPanel',
            'description' => 'Request a quote for B2C hotel booking software, a B2B agent portal or a complete B2B + B2C platform. Talk to the HotelBookingPanel sales team.',
            'canonical'   => route('contact'),
            'og_type'     => 'website',
            'og_image'    => url('public/logo/favicon.png'),
            'twitter_card'=> 'summary',
        ];
        return view('pages.contact', compact('countries', 'seo'));
    }

    public function blogs(Request $request)
    {
        $blogs = Blog::with('category')
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        if ($request->ajax()) {
            return response()->json([
                'html'         => view('blogs._cards', compact('blogs'))->render(),
                'hasMorePages' => $blogs->hasMorePages(),
            ]);
        }

        $seo = [
            'title'       => 'Blog — HotelBookingPanel',
            'description' => 'Read the latest articles, guides and news about hotel booking automation, property management software, and the hospitality industry on the HotelBookingPanel blog.',
            'canonical'   => route('blogs.index'),
            'og_type'     => 'website',
            'og_image'    => url('public/logo/favicon.png'),
            'twitter_card'=> 'summary',
        ];

        return view('blogs.index', compact('blogs', 'seo'));
    }

    public function blogShow(string $slug)
    {
        $blog = Blog::with('category')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $seo = [
            'title'              => ($blog->meta_title ?: $blog->title) . ' — HotelBookingPanel Blog',
            'description'        => $blog->meta_description ?: ($blog->excerpt ?: 'Read this article on the HotelBookingPanel blog.'),
            'canonical'          => route('blog.show', $blog->slug),
            'og_type'            => 'article',
            'og_image'           => $blog->featured_image ? url('public/' . $blog->featured_image) : url('public/logo/favicon.png'),
            'twitter_card'       => 'summary_large_image',
            'og_published_time'  => $blog->published_at?->toIso8601String(),
            'og_section'         => $blog->category?->name,
        ];

        return view('blogs.show', compact('blog', 'seo'));
    }
}
