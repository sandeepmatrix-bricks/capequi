<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if (request()->is('thank-you'))
        <meta name="robots" content="noindex, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    @else
        <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    @endif

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('public/assets/frontend/images/home/favicon.png') }}" sizes="32x32">

    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-E9260KQ1D2"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-E9260KQ1D2');
    </script>

    <!-- Google Tag Manager -->
    <script>
        (function(w,d,s,l,i){
            w[l]=w[l]||[];
            w[l].push({'gtm.start': new Date().getTime(), event:'gtm.js'});
            var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),
            dl=l!='dataLayer'?'&l='+l:'';
            j.async=true;
            j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;
            f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-T6LVTJDP');
    </script>

    @php
        $seo = DB::table('seo')->where('page_url', request()->url())->first();
    @endphp

    @if($seo)
        <title>{{ $seo->meta_title ?? 'Capequibox' }}</title>
        @if(!empty($seo->meta_description))
            <meta name="description" content="{{ $seo->meta_description }}">
        @endif
        @if(!empty($seo->meta_keywords))
            <meta name="keywords" content="{{ $seo->meta_keywords }}">
        @endif
        @if(!empty($seo->meta_author))
            <meta name="author" content="{{ $seo->meta_author }}">
        @endif
        @if(!empty($seo->canonical_tag))
            {!! $seo->canonical_tag !!}
        @endif
        @if(!empty($seo->hreflang_tag))
            {!! $seo->hreflang_tag !!}
        @endif
        
        @if($seo && isset($seo->og_tags))
    {!! str_replace('><', ">\n<", $seo->og_tags) !!}
@endif

    @else
        <title>Capequibox</title>
    @endif

    <meta name="google-site-verification" content="hpxoVQ1gmFSrpx3bd6DEv9fxkiL7GaOmqbDSB2pbs_0" />

    <!-- CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{ asset('public/assets/frontend/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/frontend/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="{{ asset('public/assets/frontend/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/frontend/css/media.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/frontend/css/magnific-popup.css') }}">
    @php
    $path = request()->path();

    $breadcrumbMap = [
        'application/die-casting' => 'Die Casting',
        'application/extrusion' => 'Extrusion',
        'application/metal-treatment-metallurgy' => 'Metal Treatment & Metallurgy',
        'application/furnaces-and-technology' => 'Furnaces and Technology',
        'application/hydraulic-metal-working-fluids' => 'Hydraulic & Metal Working Fluids',
        'application/cast-house-solutions' => 'Cast House Solutions',
        'application/predictive-maintenance' => 'Predictive Maintenance',
    ];
@endphp

@if(array_key_exists($path, $breadcrumbMap))
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "{{ url('/') }}"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "{{ $breadcrumbMap[$path] }}",
      "item": "{{ url($path) }}"
    }
  ]
}
</script>
@endif
@php
    $brandSchemas = [

        'brand/aluminium-martigny-france' => [
            'name' => 'Aluminium Martigny Foundry Fluxes, Coatings & Equipment',
            'description' => 'Aluminium Martigny offers foundry fluxes including aluminium flux and flux powder, insulating coatings, spray flux, zinc flux, and Qualiflash degassing equipment for aluminum and non-ferrous metal foundries in India.',
            'keywords' => 'aluminium degassing, aluminium flux, aluminium flux powder, flux powder, foundry fluxes, insulating coatings, spray flux, zinc flux, degassing equipment, Qualiflash, foundry chemicals, metal treatment flux',
            'about' => 'Foundry Fluxes, Coatings and Degassing Equipment'
        ],

        'brand/ceramtec-gmbh-germany' => [
            'name' => 'CeramTec Aluminium Titanate Ceramic Solutions',
            'description' => 'CeramTec offers high-performance aluminium titanate ceramic products for foundry and high-temperature applications.',
            'keywords' => 'aluminium titanate, aluminum titanate ceramics, thermal shock resistant ceramics',
            'about' => 'Aluminium Titanate Ceramics'
        ],

        'brand/hoesch-metallurgie-gmbh-germany' => [
            'name' => 'Hoesch Metallurgie Aluminum Master Alloys & Pure Metals',
            'description' => 'Hoesch Metallurgie offers alloying additives, premium aluminum master alloys, and pure metals.',
            'keywords' => 'aluminum master alloys, master alloy aluminium, grain refiners',
            'about' => 'Aluminum Master Alloys and Metallurgical Additives'
        ],

        'brand/ceranovis-gmbh-germany' => [
            'name' => 'Ceranovis Nano-Ceramic Coatings & Mould Coatings',
            'description' => 'Ceranovis offers advanced nano ceramic coatings and mould coatings for aluminum casting.',
            'keywords' => 'nano ceramic coating, ingot coating, LPDC mould coating',
            'about' => 'Advanced Nano-Ceramic and Mould Coatings'
        ],

        'brand/foundry-chem-srl-italy' => [
            'name' => 'Foundry Chem Hydraulic Safety Fluids & Metalworking Lubricants',
            'description' => 'Foundry Chem offers hydraulic safety fluids and metalworking lubricants.',
            'keywords' => 'hydraulic oil suppliers, metalworking fluids',
            'about' => 'Hydraulic Safety Fluids and Metalworking Lubricants'
        ],

        'brand/lac-sro-czech-republic' => [
            'name' => 'LAC Electrical Melting Furnaces & Holding Furnaces',
            'description' => 'LAC offers advanced electrical melting furnaces and holding furnaces.',
            'keywords' => 'electrical melting furnace, aluminum melting furnace',
            'about' => 'Electrical Melting and Holding Furnaces'
        ],

        'brand/gefond-srl-italy' => [
            'name' => 'Gefond Temperature Control Units & Thermoregulation Systems',
            'description' => 'Gefond offers precision temperature control units and thermoregulation systems.',
            'keywords' => 'temperature control units, thermoregulation systems',
            'about' => 'Temperature Control Units and Thermoregulation Systems'
        ],

        'brand/trennex-geigerco-schmierstoff-chemie-gmbh-germany' => [
            'name' => 'Trennex High Pressure Die Casting Lubricants & Release Agents',
            'description' => 'Trennex offers die casting lubricants, release agents, and plunger lubricants.',
            'keywords' => 'die casting lubricant, release agents, plunger lubricants',
            'about' => 'Die Casting Lubricants and Release Agents'
        ],
    ];

    $path = request()->path();
@endphp

@if(isset($brandSchemas[$path]))
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "{{ $brandSchemas[$path]['name'] }}",
  "description": "{{ $brandSchemas[$path]['description'] }}",
  "url": "{{ url($path) }}",
  "inLanguage": "en",
  "isPartOf": {
    "@type": "WebSite",
    "name": "Capequibox",
    "url": "https://capequi.com"
  },
  "about": {
    "@type": "Thing",
    "name": "{{ $brandSchemas[$path]['about'] }}"
  },
  "keywords": "{{ $brandSchemas[$path]['keywords'] }}",
  "mainEntity": {
    "@type": "Organization",
    "@id": "{{ url($path) }}#organization"
  }
}
</script>
@endif
@php
$breadcrumbMap = [

    // ===============================
    // BRAND PAGES
    // ===============================
    'brand/trennex-geigerco-schmierstoff-chemie-gmbh-germany' => 'Trennex - Geiger+Co Schmierstoff Chemie GmbH - Germany',
    'brand/aluminium-martigny-france' => 'Aluminium Martigny - France',
    'brand/hoesch-metallurgie-gmbh-germany' => 'Hoesch Metallurgie GmbH - Germany',
    'brand/gefond-srl-italy' => 'Gefond SRL - Italy',
    'brand/lac-sro-czech-republic' => 'LAC s.r.o. - Czech Republic',
    'brand/ceranovis-gmbh-germany' => 'Ceranovis GmbH - Germany',
    'brand/foundry-chem-srl-italy' => 'Foundry Chem Srl - Italy',

    // ===============================
    // OTHER PRODUCTS
    // ===============================
    'other-products/boron-nitride-and-calcium-hexaboride' => 'Boron Nitride and Calcium Hexaboride',
    'other-products/molten-metal-level-sensors' => 'Molten Metal Level Sensors',
    'other-products/advanced-ceramics' => 'Advanced Ceramics',

    // ===============================
    // APPLICATION PAGES (already added earlier but include here if needed)
    // ===============================
    'application/die-casting' => 'Die Casting',
    'application/extrusion' => 'Extrusion',
    'application/metal-treatment-metallurgy' => 'Metal Treatment & Metallurgy',
    'application/furnaces-and-technology' => 'Furnaces and Technology',
    'application/hydraulic-metal-working-fluids' => 'Hydraulic & Metal Working Fluids',
    'application/cast-house-solutions' => 'Cast House Solutions',
    'application/predictive-maintenance' => 'Predictive Maintenance',

];

$path = request()->path();
@endphp

@if(array_key_exists($path, $breadcrumbMap))
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "{{ url('/') }}"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "{{ $breadcrumbMap[$path] }}",
      "item": "{{ url($path) }}"
    }
  ]
}
</script>
@endif
    @stack('head')
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript>
        <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-T6LVTJDP" height="0" width="0" style="display:none;visibility:hidden"></iframe>
    </noscript>

    <header>
        <section class="main_menu">
            <div class="container">
                <div class="row v-center">
                    <div class="header-item item-left">
                        <div class="logo">
                            <a href="{{ url('/') }}">
                                <img src="{{ asset('public/assets/frontend/images/home/logo.webp') }}" alt="logo">
                            </a>
                        </div>
                    </div>

                    <!-- menu start here -->
                    <div class="header-item item-center">
                        <div class="menu-overlay"></div>
                        <nav class="menu">
                            <div class="mobile-menu-head">
                                <div class="go-back"><i class="fa fa-angle-left"></i></div>
                                <div class="current-menu-title"></div>
                                <div class="mobile-menu-close">×</div>
                            </div>
                            <ul class="menu-main">
                                <li><a href="{{ route('about_us_show') }}">About Us</a></li>

                                <li class="menu-item-has-children">
                                    <a href="#">Brands &amp; Products <i class="fa fa-angle-down"></i></a>
                                    <div class="sub-menu mega-menu row mega-menu-column-4 scrollbar" id="style-3">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="row">
                                                    <div class="col-md-6 list-item border-right-one">
                                                        <h3>Product by Brands</h3>
                                                        @php
                                                            $fetch_all_brands = DB::table('products_brands')
                                                                ->where('status', 1)
                                                                ->where(function($q) {
                                                                    $q->whereNull('other_product')
                                                                      ->orWhere('other_product', '');
                                                                })->get();
                                                        @endphp
                                                        <ul>
                                                            @foreach($fetch_all_brands as $brand)
                                                                <li><a href="{{ route('brand_details_show', $brand->slug) }}">{{ $brand->title }}</a></li>
                                                            @endforeach
                                                        </ul>

                                                        @php
                                                            $fetch_other_brands = DB::table('products_brands')
                                                                ->where('status', 1)
                                                                ->where('other_product', 1)
                                                                ->whereNotIn('slug', ['other-products', 'other-product'])
                                                                ->whereNotIn('title', ['Other Products', 'Other Product'])
                                                                ->orderByDesc('id')
                                                                ->limit(3)
                                                                ->get();
                                                        @endphp

                                                        <!--@if($fetch_other_brands->isNotEmpty())-->
                                                        <!--    <h3>Other Products</h3>-->
                                                        <!--    <ul>-->
                                                        <!--        @foreach($fetch_other_brands as $brand)-->
                                                        <!--            <li><a href="{{ route('others_product_show', $brand->slug) }}">{{ $brand->title }}</a></li>-->
                                                        <!--        @endforeach-->
                                                        <!--    </ul>-->
                                                        <!--@endif-->
                                                        
                                                        
                                                        @if($fetch_other_brands->isNotEmpty())
                                                            <h3>Other Products</h3>
                                                            <ul>
                                                                @foreach($fetch_other_brands as $brand)
                                                                    <li>
                                                                        @if($brand->title === 'Molten Metal Level Sensors')
                                                                            {{ $brand->title }}
                                                                        @else
                                                                            <a href="{{ route('others_product_show', $brand->slug) }}">
                                                                                {{ $brand->title }}
                                                                            </a>
                                                                        @endif
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif

                                                    </div>

                                                    <div class="col-md-6 list-item border-right-one">
                                                        <h3>Product by Applications</h3>
                                                        @php
                                                            $fetch_all_application = DB::table('products_application')
                                                                ->where('status', 1)->get();
                                                        @endphp
                                                        <ul>
                                                            @foreach($fetch_all_application as $application)
                                                                <li><a href="{{ route('application_details_show', $application->slug) }}">{{ $application->title }}</a></li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-7 list-item">
                                                <h3>Product by Category</h3>
                                                <div class="row gridrow">
                                                    @php
                                                        $fetch_cat = DB::table('products_category')
                                                            ->where('status', 1)
                                                            ->orderBy('priority','ASC')->get();
                                                    @endphp

                                                    @foreach($fetch_cat as $cat)
                                                        <div class="list-item col-md-4">
                                                            <h6>{{ $cat->title }}</h6>
                                                            <ul>
                                                                @php
                                                                    $fetch_products = DB::table('products')
                                                                        ->where('product_category_id', $cat->id)
                                                                        ->where('status', 1)
                                                                        ->get();
                                                                @endphp
                                                                @foreach($fetch_products as $product)
                                                                    <li><a href="{{ $product->description }}">{{ $product->title }}</a></li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <li><a href="{{ route('solutions_show') }}">Solutions</a></li>
                                <li><a href="{{ route('esg_show') }}">ESG</a></li>
                                <li><a href="{{ route('news_events_show') }}">News & Events</a></li>
                                <li><a href="{{ route('career_show') }}">Careers</a></li>
                                <li><a href="{{ route('contact_us_show') }}">Contact</a></li>
                            </ul>
                        </nav>
                    </div>
                    <!-- menu end here -->

                    <div class="header-item header-right-item item-right">
                        <ul>
                            <li class="search-icon">
                                <a href="javascript:void(0);" class="search-toggle">
                                    <i class="fa fa-search"></i> <span>Search</span>
                                </a>
                                <div class="search_form">
                                    <form action="https://capequi.com/search-result" method="get">
                                        <div class="searchbox input-group">
                                            <input type="text" class="form-control" name="keyword" placeholder="Search Keyword">
                                            <span class="input-group-btn">
                                                <button type="submit" class=""><i class="fa fa-search"></i></button>
                                            </span>
                                        </div>
                                    </form>
                                </div>
                            </li>
                        </ul>

                        <div class="mobile-menu-trigger"><span></span></div>
                    </div>
                </div>
            </div>
        </section>
    </header>

    @yield('content')

    <!-- Footer -->
    <footer class="bg-dark text-light">
        <div class="container-fluid">
            <div class="f-items">
                <div class="row">
                    <div class="col-lg-4 col-md-5 col-sm-12 footer-item">
                        <div class="f-item about">
                            <img class="logo" src="{{ asset('public/assets/frontend/images/home/logo.webp') }}" alt="Logo">
                            @php
                                $footer = DB::table('footer_content')->where('id',1)->first();
                            @endphp
                            @if($footer)
                                {!! $footer->description !!}
                            @endif
                        </div>

                        <ul class="footer-social">
                            <h6>Follow Us</h6>
                            @if(!empty($footer->linkedin_url))
                                <li><a href="{{ $footer->linkedin_url }}"><i class="fa fa-linkedin"></i></a></li>
                            @endif
                            @if(!empty($footer->facebook_url))
                                <li><a href="{{ $footer->facebook_url }}"><i class="fa fa-facebook-f"></i></a></li>
                            @endif
                            @if(!empty($footer->instagram_url))
                                <li><a href="{{ $footer->instagram_url }}"><i class="fa fa-instagram"></i></a></li>
                            @endif
                            @if(!empty($footer->twitter_url))
                                <li><a href="{{ $footer->twitter_url }}"><i class="fa fa-twitter"></i></a></li>
                            @endif
                        </ul>
                    </div>

                    <div class="col-lg-offset-1 col-lg-3 col-md-3 col-sm-12 footer-item">
                        <div class="f-item link">
                            <h4 class="widget-title">Corporate</h4>
                            <ul class="foot">
                                <li><a href="{{ route('about_us_show') }}">About Us</a></li>
                                <li><a href="{{ route('solutions_show') }}">Solutions</a></li>
                                <li><a href="{{ route('esg_show') }}">ESG</a></li>
                                <li><a href="{{ route('sustainability_show') }}">Sustainability</a></li>
                                <li><a href="{{ route('news_events_show') }}">Events & News</a></li>
                                <li><a href="{{ route('career_show') }}">Careers</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-12 footer-item">
                        <h4 class="widget-title">Contact Us</h4>
                        @php
                            $contact = DB::table('contact_details')->where('id',1)->first();
                        @endphp
                        <div class="opening-hours">
                            <li><a href="mailto:{{ $contact->contact_email }}"><div class="fot-box"><img src="{{ asset('public/assets/frontend/images/icons/email.webp') }}" alt="email"/><span>{{ $contact->contact_email }}</span></div></a></li>
                            <li><a href="tel:{{ $contact->contact_phone }}"><div class="fot-box"><img src="{{ asset('public/assets/frontend/images/icons/phone.webp') }}" alt="phone"/><span>{{ $contact->contact_phone }}</span></div></a></li>
                            <li><p><div class="fot-box"><a href="#"><img src="{{ asset('public/assets/frontend/images/icons/location.webp') }}" alt="location"/><span>{{ $contact->address }}</span></a></div></p></li>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-md-12">
                        <p>Copyright © 2026 Capequibox. All rights reserved. Designed By <a target="_blank" href="https://www.matrixbricks.com/">Matrix Bricks</a></p>
                    </div>
                    <div class="col-lg-4 col-md-12 text-end">
                        <ul>
                            <li><a href="#">Terms &amp; Conditions</a></li>
                            <li><a href="{{ route('privacy_policy_show') }}">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <a href="{{ $footer->whatsapp_url }}" target="_blank" id="whatsapp-icon">
        <img src="{{ asset('public/assets/frontend/images/icons/whatsapp.webp') }}" alt="Chat with us on WhatsApp">
    </a>

    <!-- JS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="{{ asset('public/assets/frontend/js/owl.carousel.js') }}"></script>
    <script src="{{ asset('public/assets/frontend/js/jquery.scrollUp.min.js') }}"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="{{ asset('public/assets/frontend/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('public/assets/frontend/js/menu.js') }}"></script>
    <script src="{{ asset('public/assets/frontend/js/custom.js') }}"></script>
    <script src="{{ asset('public/assets/frontend/js/jquery.magnific-popup.js') }}"></script>
    <script src="https://www.google.com/recaptcha/api.js?render=6LeRvKkqAAAAADzqifBXE0lhBAzkUqKGLfUIeTYD"></script>

</body>

</html>
