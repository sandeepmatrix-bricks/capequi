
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
                                    ->where('page_title','=','contacts')
                                    ->first();
            @endphp
            @if(isset($fetch_banner_image))
                <img src="{{asset('public/assets/frontend/images/breadcrumb')}}/{{$fetch_banner_image->image_upload}}" class="img-responsive">
            @else
                <img src="{{asset('public/assets/frontend/images/breadcrumb/contact-bg.jpg')}}" class="img-responsive">
            @endif
      </div>
      <div class="banner-product-breadcrumb-info text-center">
        <!-- <img src="images/logos/amf.png" class="breadcrumb-logo"> -->
        <h2>Contact</h2>
        <!--<h6>Products, materials and equipment for non-ferrous foundries</h6>-->
      </div>
    </section>

    <section class="breadcrumb-new-wrap">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="breadcrumb">
              <ul>
                <li><a href="{{url('/')}}">Home</a></li>
                <li>Contact</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    @php  
    $fetch_contact_details = DB::table('contact_details')
                        ->where('id','=',1)
                        ->first();
    @endphp
    <section class="contact_page_sec">
      <div class="container">
        <div class="row">
          <div class="col-md-5">
            <div class="heading">
              <h2>Head Office</h2>
            </div>
            <div class="contact_info">
              <div class="icon">
                <i class="fa fa-map-marker"></i>
              </div>
              <div class="contact_text">
                <p>{{$fetch_contact_details->address}}<br><a href="{{$fetch_contact_details->map_url}}" target="_blank">View Map <i class="fa fa-angle-right"></i></a></p>
              </div>
            </div>
            <div class="contact_information">
              <div class="heading">
                <h2>Drop us an email at </h2>
              </div>
              <div class="contact_info">
                <div class="icon">
                  <i class="fa fa-envelope"></i>
                </div>
                <div class="contact_text">
                  <p><a href="mailto:{{$fetch_contact_details->contact_email}}">{{$fetch_contact_details->contact_email}}</a></p>
                  <p><a href="mailto:{{$fetch_contact_details->contact_email2}}">{{$fetch_contact_details->contact_email2}}</a></p>
                  
                </div>
              </div>
              <div class="heading">
                <h2>Contact Number</h2>
              </div>
              <div class="contact_info">
                <div class="icon">
                  <i class="fa fa-phone"></i>
                </div>
                <div class="contact_text">
                  <p><a href="tel:{{$fetch_contact_details->contact_phone}}">{{$fetch_contact_details->contact_phone}}</a></p>
                  <p><a href="tel:{{$fetch_contact_details->contact_phone2}}">{{$fetch_contact_details->contact_phone2}}</a></p>
                  
                </div>
              </div>
            </div>
            <!-- === -->
            <!-- <div class="heading">
              <h2>Works & Warehouse</h2>
            </div>
            <div class="contact_info">
              <div class="icon">
                <i class="fa fa-map-marker"></i>
              </div>
              <div class="contact_text">
                <p>Plot A-51, Additional MIDC, Anandnagar,<br> Ambernath East Thane 421506 Maharashtra India.<br><a href="#">View Map <i class="fa fa-angle-right"></i></a></p>
              </div>
            </div>
            <div class="contact_info">
              <div class="icon">
                <i class="fa fa-map-marker"></i>
              </div>
              <div class="contact_text">
                <p>Plot A-51, Additional MIDC, Anandnagar,<br> Ambernath East Thane 421506 Maharashtra India.<br><a href="#">View Map <i class="fa fa-angle-right"></i></a></p>
              </div>
            </div>
            <div class="contact_info">
              <div class="icon">
                <i class="fa fa-map-marker"></i>
              </div>
              <div class="contact_text">
                <p>Plot A-51, Additional MIDC, Anandnagar,<br> Ambernath East Thane 421506 Maharashtra India.<br><a href="#">View Map <i class="fa fa-angle-right"></i></a></p>
              </div>
            </div>
            <div class="contact_info">
              <div class="icon">
                <i class="fa fa-map-marker"></i>
              </div>
              <div class="contact_text">
                <p>Plot F-37, Additional MIDC, Anandnagar,<br> Ambernath East Thane 421506 Maharashtra India.<br><a href="#">View Map <i class="fa fa-angle-right"></i></a></p>
              </div>
            </div> -->
          </div>
          <div class="col-md-7">
            <div class="contact_img" data-aos="fade-up" data-aos-duration="1000">
              <div class="row">
                <div class="col-md-4 col-sm-4 col-xs-4">
                  <div class="contact_img1">
                    <img src="{{asset('public/about-us')}}/{{$fetch_contact_details->image1_upload}}" alt="">
                  </div>
                </div>
                <div class="col-md-8 col-sm-8 col-xs-8">
                  <div class="contact_img2 mt-50">
                    <img src="{{asset('public/about-us')}}/{{$fetch_contact_details->image2_upload}}" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="contact_page_sec_two">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-offset-1 col-md-10 col-sm-12">
            <div class="contact_page_form" data-aos="fade-up" data-aos-duration="1000">
              <div class="heading">
                <h2>Contact Form</h2>
              </div>
<form id="contactForm" action="{{ route('contact_us_show_submit') }}" method="post" onsubmit="return validateRecaptcha();">
    {{ csrf_field() }}

    {{-- Honeypot Field --}}
    <input type="text" name="website" style="display:none">

    <div class="form-group col-md-6">
        <label>First Name <span>*</span></label>
        <input type="text" name="first_name" class="form-control" required="">
        @error('first_name') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="form-group col-md-6">
        <label>Last Name <span>*</span></label>
        <input type="text" name="last_name" class="form-control" required="">
        @error('last_name') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="form-group col-md-6">
        <label>Email <span>*</span></label>
        <input type="email" name="email_id" class="form-control" required="">
        @error('email_id') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

   <div class="form-group col-md-6">
    <label>Phone Number <span>*</span></label>
    <input type="text"
           name="phone_number"
           class="form-control"
           placeholder="Enter phone number"
           required>

    @error('phone_number')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

    <div class="form-group col-md-12">
        <label>Message</label>
        <textarea class="form-control" name="intro"></textarea>
    </div>

    <div class="form-group col-md-12">
        <div class="g-recaptcha" data-sitekey="6Le21pYrAAAAANoutMW4QcAytLnnz7WvyL7LwfdG"></div>
        @error('captcha') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="form-group text-center col-md-12">
        <button type="submit" class="btn">Submit</button>
    </div>
</form>

<script>
    function validateRecaptcha() {
        var response = grecaptcha.getResponse();
        if (response.length === 0) {
            alert("Please verify the reCAPTCHA before submitting.");
            return false; // prevent form submit
        }
        return true; // allow form submit
    }
</script>

{{-- Load reCAPTCHA --}}
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="our_presence_sec">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="heading text-center" data-aos="fade-up" data-aos-duration="1000">
                <h2>Our presence</h2>
              </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3 col-sm-6">
            <div class="our_presence_img">
              <img src="{{asset('public/assets/frontend/images/contact/chennai.webp')}}" class="img-responsive">
              <h4>Chennai</h4>
            </div>
          </div>
          <div class="col-md-3 col-sm-6">
            <div class="our_presence_img">
              <img src="{{asset('public/assets/frontend/images/contact/noida.webp')}}" class="img-responsive">
              <h4>Noida</h4>
            </div>
          </div>
          <div class="col-md-3 col-sm-6">
            <div class="our_presence_img">
              <img src="{{asset('public/assets/frontend/images/contact/kolkatta.webp')}}" class="img-responsive">
              <h4>Kolkata</h4>
            </div>
          </div>
          <div class="col-md-3 col-sm-6">
            <div class="our_presence_img">
              <img src="{{asset('public/assets/frontend/images/contact/ahmedabad.webp')}}" class="img-responsive">
              <h4>Ahmedabad</h4>
            </div>
          </div>
        </div>
      </div>
    </section>


@endsection