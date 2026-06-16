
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


<div class="silder-for">
    <div class="swiper-container main-silder-swiper-04">
        <div class="swiper-wrapper">
            @foreach($banner_details as $banner_img)
            <div class="swiper-slide">
                <div class="silder-img overlay-black-middle">
                    <img src="{{ asset('public/banner/image/' . $banner_img->img_src) }}" data-swiper-parallax="30%"
                        alt="image">
                </div>
                <div class="silder-content">
                    @if($banner_img->id == 11)
                    <div class="inner-content dark-banner-text">
                        
                        <h1 class="title">
                            <span>{{ $banner_img->title}}</span><br />
                            <!-- <strong></strong><br /> -->
                        </h1>
                        <p class="m-b30">{!! $banner_img->description !!}</p>
                       
                    </div>
                    @else
                     <div class="inner-content">
                        
                        <h1 class="title">
                            <span>{{ $banner_img->title}}</span><br />
                            <!-- <strong></strong><br /> -->
                        </h1>
                        <p class="m-b30">{!! $banner_img->description !!}</p>
                       
                    </div>   
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <div class="swiper-pagination"></div>
    </div>
    <div class="down-bottom">
        <a href="#why-we">
            <strong>
                <strong class="b1"></strong>
                <strong class="b2"></strong>
                <strong class="b3"></strong>
                <strong class="b4"></strong>
            </strong>
            <em class="slightDown"><span></span></em>
            <span class="hidden">Scroll down</span>
        </a>
    </div>
</div>

<section class="applications-wrap" id="why-we">
    <svg class="svg-bg" width="851px" height="968px" viewBox="0 0 851 968" version="1.1"
        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
        <g id="Design" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" stroke-linecap="round"
            stroke-linejoin="round" stroke-opacity="0.6">
            <g id="Homepage_V7_R2_GMED" transform="translate(-589.000000, -610.000000)" stroke="#ECF2F6"
                stroke-width="200" class="path">
                <path
                    d="M1563,710.403561 C1348.91787,709.86548 1183.5461,709.86548 1066.88471,710.403561 C855.507938,711.370183 693.433719,874.168522 689.089158,1085.36073 C684.729969,1296.81656 840.706453,1468.63402 1050.0938,1475.70793 C1140.64205,1478.76402 1270.56633,1478.76402 1439.86663,1475.70793 L1439.86663,1227.28844 L1563,1208.29608"
                    id="Mask"></path>
            </g>
        </g>
    </svg>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="heading text-center">
                    <h2>Applications</h2>
                    <p>A wide range of applications for end-to-end processes of non-ferrous segments, covering primary & secondary aluminium.</p>
                </div>
                <div class="industires owl-carousel owl-theme">
                  @foreach($application_home_details as $application)
                    <div class="industires-box">
                        <div class="industires-thumbnail">
                            <a href="#">
                                <img class="img-fluid" src="{{ asset('public/product_application/image/' . $application->img_src) }}" alt="image">
                            </a>
                        </div>
                        <div class="industires-content">
                            <h3>{{ $application->title}}</h3>
                           <p>{{ $application->short_description }}</p>

                           <?php
                            $multi_application = DB::table('list_application')
                            ->where('product_application_id', $application->id)
                            ->where('status','1')
                           ->get();
                           ?>

                            <ul>
                            @foreach($multi_application as $list)
                                <li><a href="{{route('application_details_show')}}/{{$application->slug}}"><i class="fa fa-square"></i>{{ $list->title }}</a></li>
                               @endforeach
                            </ul>
                            <div class="link-box">
                                <a href="{{route('application_details_show')}}/{{$application->slug}}" class="di_link">
                                    <i class="fa fa-angle-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                   
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>




<section class="brand-wrap">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 hidden-xs hidden-sm">
            <div class="brand-img">
              <img src="{{ asset('public/about/image/image/' . $about_img_list->img_src) }}" class="img-responsive" alt="image">
            </div>
          </div>
          
          <div class="col-md-12 hidden-md hidden-lg hidden-xl">
           <div class="brand-img">
  <a href="{{ asset('public/about/image/image/' . $about_img_list->img_src) }}" data-fancybox="gallery" data-caption="Click to zoom and view more details">
    <img src="{{ asset('public/about/image/image/' . $about_img_list->img_src) }}" class="img-responsive" alt="Image">
  </a>
  <p class="image-description">Click the image to zoom in.</p>
</div>
          </div>
        </div>
      </div>
    </section>
    


<!-- <div class="properties1-section-area">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="heading text-center">
              <h2>Sustaibility</h2>
              <p>Lorem Ipsum is simply dummy text of the printing and typesetting</p>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-offset-2 col-lg-8">
            <div class="property-slider-area owl-carousel">
              <div class="property-boxarea">
                <div class="img1 image-anime reveal">
                  <img src="images/sustaibility/1.jpg" alt="">
                </div>
                <div class="content-area">
                  <h2>Sustainable is attainable</h2>
                  <h6>1722 Pollich Heights, Kamronview</h6>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                  <div class="btn-area1">
                    <a href="#" class="read-link">Read More</a>
                  </div>
                </div>
              </div>

              <div class="property-boxarea">
                <div class="img1 image-anime reveal">
                  <img src="images/sustaibility/2.jpg" alt="">
                </div>
                <div class="content-area">
                  <h2>Sustainable is attainable</h2>
                  <h6>1722 Pollich Heights, Kamronview</h6>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                  <div class="btn-area1">
                    <a href="#" class="read-link">Read More</a>
                  </div>
                </div>
              </div>

              <div class="property-boxarea">
                <div class="img1 image-anime reveal">
                  <img src="images/sustaibility/3.jpg" alt="">
                </div>
                <div class="content-area">
                  <h2>Sustainable is attainable</h2>
                  <h6>1722 Pollich Heights, Kamronview</h6>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                  <div class="btn-area1">
                    <a href="#" class="read-link">Read More</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> -->

    <div class="about-section-area">
      <div class="container">
        <div class="row">
          <div class="col-lg-7">
            <div class="about-text" data-aos="fade-up" data-aos-duration="1000">
              <div class="heading text-left" >
                <h2>{{ $about_home_list->title }} </h2>
                <p> {{ $about_home_list->sub_title }} </p>
              </div>
              <p> {!! $about_home_list->description !!} </p>
              <a href="{{route('sustainability_show')}}" class="btn">Know More</a>

            </div>
          </div>
          <div class="col-lg-5">
            <div class="about-img">
              <img src="{{ asset('public/about/home/image/' . $about_home_list->img_src) }}" class="img-responsive" alt="image">
            </div>
          </div>
        </div>
      </div>
    </div>
<section class="news-section sec-pad">
    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-8 col-md-8 col-sm-12">
                <div class="heading text-left">
                    <h2>News & Events </h2>
                    <p>Explore our latest events</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="text-right">
                    <a href="{{route('news_events_show')}}" class="btn">Read More</a>
                </div>
            </div>
        </div>
        <div class="row clearfix hidden-xs hidden-sm">
          @foreach($event_home_details as $event)
            <div class="col-lg-4 col-md-4 col-sm-12 news-block">
                <div class="news-block-one">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image">
                                <img src="{{ asset('public/event/image/' . $event->img_src) }}" alt="image">
                            </figure>
                            <div class="link-btn"><a href="{{route('news_events_details_show')}}/{{ $event->slug }}"><i class="fa fa-plus"></i></a></div>
                        </div>
                        <div class="lower-content">
                            <div class="category"><a href="{{route('news_events_details_show')}}/{{ $event->slug }}">{{ $event->title }}</a></div>
                            <ul class="post-info clearfix">
                                <li><i class="fa fa-map-marker" style="color:rgb(15, 117, 182);"></i>&nbsp;&nbsp;{{ $event->location }}</li>
                                <li> <i class="fa fa-calendar" style="color:rgb(15, 117, 182);" aria-hidden="true"></i>&nbsp;&nbsp;{{ $event->event_date }}</li>
                            </ul>
                            <h3><a href="{{route('news_events_details_show')}}/{{ $event->slug }}">{!! $event->description !!}</a></h3>
                            <div class="lower-box">
                                <div class="link"><a href="{{route('news_events_details_show')}}/{{ $event->slug }}">Read More</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="row hidden-lg hidden-md ">
            
            <div class="col-md-12">
                <div class="eventsnews owl-carousel owl-theme">
                    @foreach($event_home_details as $event)
                    <div class="news-block">
                <div class="news-block-one">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image">
                                <img src="{{ asset('public/event/image/' . $event->img_src) }}" alt="image">
                            </figure>
                            <div class="link-btn"><a href="{{route('news_events_details_show')}}/{{ $event->slug }}"><i class="fa fa-plus"></i></a></div>
                        </div>
                        <div class="lower-content">
                            <div class="category"><a href="{{route('news_events_details_show')}}/{{ $event->slug }}">{{ $event->title }}</a></div>
                            <ul class="post-info clearfix">
                                <li><i class="fa fa-map-marker" style="color:rgb(15, 117, 182);"></i>&nbsp;&nbsp;{{ $event->location }}</li>
                                <li> <i class="fa fa-calendar" style="color:rgb(15, 117, 182);" aria-hidden="true"></i>&nbsp;&nbsp;{{ $event->event_date }}</li>
                            </ul>
                            <h3><a href="{{route('news_events_details_show')}}/{{ $event->slug }}">{!! $event->description !!}</a></h3>
                            <div class="lower-box">
                                <div class="link"><a href="{{route('news_events_details_show')}}/{{ $event->slug }}">Read More</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
                </div>
            </div>
            
        </div>
    </div>
</section>

<div class="cta1-section-area sp1">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="cta-header heading1">
                    <h2 class="text-anim">Subscribe To Our Newsletter!</h2>
                    <p>Join our subscribers list to get the latest news and special offers.</p>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="cta-btn-area">
                    <div class="subs-form">
                      <form action="{{ route('news_letter_submit') }}" method="POST" class="mailchimp-sform">
    @csrf
    <input type="email" name="email_id" placeholder="Enter your Email" class="form-control" required>
<br>
    <div class="g-recaptcha" data-sitekey="6Le21pYrAAAAANoutMW4QcAytLnnz7WvyL7LwfdG"></div>

    <button type="submit" class="btn custom-btn">Subscribe</button>
</form>

<!-- Modal -->
<!--<div class="modal fade sara-home-popup-wrap" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel">-->
<!--  <div class="modal-dialog modal-lg" role="document">-->
<!--    <div class="modal-content">-->

      <!-- Hidden label for screen readers -->
<!--      <h2 id="imageModalLabel" class="visually-hidden">Image Preview Modal</h2>-->

<!--      <div class="modal-body text-center position-relative">-->
        <!-- Close button on image -->
<!--        <button type="button" class="close image-close-btn" data-dismiss="modal" aria-label="Close">-->
<!--          <span aria-hidden="true">&times;</span>-->
<!--        </button>-->
<!--        <img src="https://capequi.com/public/assets/frontend/images/home/capequi-pop-banner.webp" -->
<!--             alt="Popup Image" -->
<!--             class="img-responsive center-block popup-image" -->
<!--             width="479" height="479" -->
<!--             title="Exhibition Image">-->
<!--      </div>-->

<!--    </div>-->
<!--  </div>-->
<!--</div>-->





<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
    document.querySelector('.mailchimp-sform').addEventListener('submit', function (e) {
        var recaptcha = grecaptcha.getResponse();

        if (recaptcha.length === 0) {
            e.preventDefault(); // Prevent form submission
            alert("Please complete the reCAPTCHA to subscribe.");
        }
    });
</script>



                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection