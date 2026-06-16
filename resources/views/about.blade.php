
@extends('auth.app')

@push('head')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Capequi Box Ventures Pvt. Ltd.",
  "url": "https://capequi.com",
  "logo": "https://capequi.com/public/assets/frontend/images/home/logo.webp",
  "description": "Capequi Box Ventures Pvt. Ltd. is a Mumbai‑based engineering company founded in 2018, specializing in cutting‑edge aluminium casting, die casting, extrusion and foundry treatments. In exclusive partnership with global technology leaders from Germany, France, Italy and the USA, Capequi delivers innovative solutions such as nanoceramic coatings, degassing fluxes, master alloys, heating elements, predictive maintenance systems and eco‑safe hydraulic fluids. Trusted by aluminium foundries and die‑casters across India, the company excels in process optimization, cost‑efficiency and sustainable industry 4.0 practices under visionary leadership of Managing Director Ketan Sheth and Director Hetvi Sheth.",
  "email": "connect@capequi.com",
  "telephone": "+91-7304500204",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "A-3001, 3002, 3003 Oberoi Garden Estate, Next to Chandivali Film Studio, Chandivali Farm Road, Andheri East",
    "addressLocality": "Mumbai",
    "addressRegion": "Maharashtra",
    "postalCode": "400072",
    "addressCountry": "IN"
  },
  "sameAs": [
    "https://www.linkedin.com/company/capequibox"
  ],
  "founder": [
    {
      "@type": "Person",
      "name": "Ketan Sheth"
    },
    {
      "@type": "Person",
      "name": "Hetvi Sheth"
    }
  ]
}
</script>
@endpush

@section('content')
<section class="banner-product-wrap">
      <div class="banner-product-img">
          @php
            $fetch_banner_image = DB::table('inner_page_banners')
                                ->where('page_title','=','about')
                                ->first();
          @endphp
          @if(isset($fetch_banner_image))
            <img src="{{asset('public/assets/frontend/images/breadcrumb')}}/{{$fetch_banner_image->image_upload}}" class="img-responsive">
          @else
            <img src="{{asset('public/assets/frontend/images/breadcrumb/about-bg.jpg')}}" class="img-responsive">
          @endif
        
      </div>
      <div class="banner-product-breadcrumb-info text-center">
        <!-- <img src="images/logos/amf.png" class="breadcrumb-logo"> -->
        <h2>About Us</h2>
        <h6>Your partners to Modern Foundry</h6>
      </div>
    </section>

    <section class="breadcrumb-new-wrap">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="breadcrumb">
              <ul>
                <li><a href="{{url('/')}}">Home</a></li>
                <li>About Us</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>


    <section class="about-inner-area">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="about-inner-text">
                @php 
                $about_us_details = DB::table('about_us_details')
                                ->where('id','=',1)
                                ->first();
                @endphp
              <h3>{{$about_us_details->title}}</h3>
              
            </div>
          </div>
        </div>


        


        <div class="row">
          <div class="col-lg-12">
            <div class="about-inner-text">
              {!! $about_us_details->description !!}
            </div>
          </div>
        </div>
        <div class="row">
           @if($about_us_details->count_title1 != NULL)  
              <div class="col-lg-3">
                <div class="single-about-item">
                 
                  <span class="count-text">01</span>
                  <h3>{{$about_us_details->count_title1}}</h3>
                  <p>{{$about_us_details->count_description1}}</p>
                </div>
              </div>
          @endif
          @if($about_us_details->count_title2 != NULL)
          <div class="col-lg-3">
            <div class="single-about-item">
              <span class="count-text">02</span>
              <h3>{{$about_us_details->count_title2}} </h3>
              <p> {{$about_us_details->count_description2}}</p>
            </div>
          </div>
          @endif
          @if($about_us_details->count_title3 != NULL)
          <div class="col-lg-3">
            <div class="single-about-item">
              <span class="count-text">03</span>
              <h3>{{$about_us_details->count_title3}} </h3>
              <p> {{$about_us_details->count_description3}}</p>
            </div>
          </div>
          @endif
          @if($about_us_details->count_title4 != NULL)
          <div class="col-lg-3">
            <div class="single-about-item">
              <span class="count-text">04</span>
              <h3>{{$about_us_details->count_title4}} </h3>
              <p>{{$about_us_details->count_description4}}</p>
            </div>
          </div>
        </div>
        @endif
        <div class="row">
          <div class="col-lg-12">
            <div class="about-inner-text">
              {!! $about_us_details->main_description !!}
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="about-portfolio-area">
      <div class="container">
       <div class="row">
          <div class="col-md-12">
            <div class="heading text-center">
              <h2>Our Portfolio</h2>
            </div>
          </div>
        </div>
        @php 
        $fetch_portfolio = DB::table('about_us_portfolio')
                        ->where('id','=',1)
                        ->first();
        @endphp
        <div class="row">
          <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="dz-media">
              <img src="{{asset('public/about-us/images')}}/{{$fetch_portfolio->image1_upload}}" alt="" class="img1">
              <div class="img2">
                <img src="{{asset('public/about-us/images')}}/{{$fetch_portfolio->image2_upload}}" alt="">
              </div>
            </div>
          </div>
          <div  class="col-md-6 col-sm-6 col-xs-12">
            <div class="portfolio-text">
                <h2><img src="{{asset('public/assets/frontend/images/icons/metallurgy.png')}}" />{{$fetch_portfolio->title1}}</h2>
                {!! $fetch_portfolio->description !!}


              <h2 class="mT30"><img src="{{asset('public/assets/frontend/images/icons/furnace.png')}}" />{{$fetch_portfolio->title2}}</h2>
              {!! $fetch_portfolio->description2 !!}
                
            </div>
          </div>
          <div  class="col-md-12 col-sm-12 col-xs-12">
            <p>{!! $fetch_portfolio->short_desc !!}</p>
          </div>
        </div>
      </div>
    </section>

     <section class="team-section">
      <div class="container">
            <div class="heading text-center mB-30">
              <h2>Our Team</h2>
            </div>
        <div class="row">
          <div class="team-content-wrapper">
              @php
                $fetch_our_team = DB::table('our_team')
                                ->get();
              @endphp
              @foreach($fetch_our_team as $our_team)
                <div class="col-lg-3 col-md-6 col-sm-12">
                  <div class="team-item">
                    <div class="team-item-inner">
                      <div class="team-thumbnail">
                        <img src="{{asset('public/about-us/our-team')}}/{{$our_team->image_upload}}" alt="team-01" class="team-image">
                      </div>
                      <div class="team-content">
                        <h3 class="team-name"><a href="#">{{$our_team->full_name}}</a></h3>
                        <div class="team-designation">{{$our_team->designation}}</div>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            
            
          </div>
        </div>
      </div>
    </section>
@endsection