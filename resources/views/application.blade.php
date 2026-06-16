
@extends('auth.app')
@section('content')
<style>
.zoom-image {
  width: 100% !important; /* Ensure the image is responsive */
  transition: transform 0.2s ease !important; /* Smooth zoom transition */
  cursor: pointer !important; /* Show pointer cursor on hover */
  object-fit: cover !important; /* Ensures image aspect ratio is preserved */
}

.zoom-image:hover {
  transform: scale(1.5) !important; /* Zoom in the image */
  cursor: zoom-out !important; /* Change cursor to indicate zoom action */
  transform-origin: center center !important; /* Set zoom origin to the center of the image */
}

/* Additional: Zoom on the mouse position */
.zoom-image:hover {
  transform: scale(1.5) !important; /* Zoom in */
  transform-origin: center !important; /* Center the zoom */
}
</style>

@if($fetch_application_details->id == 12)
<section class="banner-product-wrap">
      <div class="banner-product-img" style="">
        <img src="{{asset('public/assets/frontend/images/breadcrumb/application-bg.jpg')}}" class="img-responsive">
      </div>
      <div class="banner-product-breadcrumb-info text-center">
        <!-- <img src="images/logos/amf.png" class="breadcrumb-logo"> -->
        <h2>Furnaces and Technology</h2>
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
                <li>Furnaces and Technology</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="furnces-listing-area">
      <div class="container-fluid">
        <div class="row">
            @if($fetch_application_details->description != NULL)
            <div class="col-lg-12">
            <div class="leader-text">
              <p>{{$fetch_application_details->description}}</p>
            </div>
            <div class="vertical-line mB50"></div>
          </div>
          @endif
          @php
          $fetch_application_furnace = DB::table('application_furnace')
                                    ->where('application_id','=',$fetch_application_details->id)
                                    ->get();
          @endphp
          @foreach($fetch_application_furnace as $application_furnace)
            <div class="col-lg-6">
            <div class="furnaces-item-item-box">
              <div class="row">
                <div class="col-md-6 col-sm-12">
                  <div class="furnaces-img" style="overflow: hidden !important;">
                                        <a class="image-popup-vertical-fit" href="{{asset('public/application/furnace')}}/{{$application_furnace->image_upload}}">
	<img src="{{asset('public/application/furnace')}}/{{$application_furnace->image_upload}}" width="75" height="75">
</a>
                  </div>

                </div>
                <div class="col-md-6 col-sm-12">
                  <div class="furnaces-text">
                    {!! $application_furnace->description !!}
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endforeach
          
          


        </div>
      </div>
    </section>
@else

<section class="banner-product-wrap">
      <div class="banner-product-img">
        <img src="{{asset('public/assets/frontend/images/breadcrumb/application-bg.jpg')}}" class="img-responsive">
      </div>
      <div class="banner-product-breadcrumb-info text-center">
        <!-- <img src="images/logos/amf.png" class="breadcrumb-logo"> -->
        <h2>{{$fetch_application_details->title}}</h2>
        <!--<h6>Products, materials and equipment for non-ferrous foundries</h6>-->
      </div>
    </section>

    <section class="breadcrumb-new-wrap">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="breadcrumb">
              <ul>
                <li><a href="https://capequi.com/">Home</a></li>
                <li>{{$fetch_application_details->title}}</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="listing-area">
      <div class="container">
       <!--  <div class="row">
          <div class="col-md-12">
            <div class="heading text-center">
              <h2>Our Principles</h2>
            </div>
          </div>
        </div> -->
        <div class="row">
            @if($fetch_all_brands->count() >= 1)
                @foreach($fetch_all_brands as $all_brands)
                    @php 
                        $fetch_brand_details = DB::table('products_brands')
                                            ->where('id','=',$all_brands->brand_id)
                                            ->first();
                    @endphp
                    <div class="col-md-4 col-sm-6">
                        <div class="solution-item-box">
                          <div class="solution-img">
                            <img src="{{asset('public/product_brands/image/logo')}}/{{$fetch_brand_details->logo_img_src}}" class="img-responsive">
                          </div>
                          <div class="solution-text">
                            <a href="{{route('brand_details_show')}}/{{$fetch_brand_details->slug}}">
                              <h3>{{$fetch_brand_details->title}}</h3>
                            </a>
                            <h6>{!! $fetch_brand_details->description !!}</h6>
                          </div>
                          <div class="box-projects-arrow">
                            <a href="{{route('brand_details_show')}}/{{$fetch_brand_details->slug}}"><span class="button-text">Know More </span></a>
                            <i class="fa fa-arrow-right"></i>
                          </div>
                        </div>
                    </div>
                @endforeach
            @endif
         
          
        </div>
      </div>
    </section>
@endif
@endsection