@extends('auth.app')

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
        <h2>Thank You</h2>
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
                <li>Thank You</li>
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
                
              <h3>Thank you. Our Team will get back to you soon.!</h3>
              
            </div>
          </div>
        </div>

        
      </div>
    </section>

    

     
@endsection