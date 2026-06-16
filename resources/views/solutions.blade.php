@extends('auth.app')

@section('content')
<section class="banner-product-wrap">
      <div class="banner-product-img">
          @php
            $fetch_banner_image = DB::table('inner_page_banners')
                                ->where('page_title','=','solutions')
                                ->first();
          @endphp
            @if(isset($fetch_banner_image))
                <img src="{{asset('public/assets/frontend/images/breadcrumb')}}/{{$fetch_banner_image->image_upload}}" class="img-responsive">
                
            @else
                <img src="{{asset('public/assets/frontend/images/breadcrumb/solutions-bg.jpg')}}" class="img-responsive">
            @endif
      </div>
      <div class="banner-product-breadcrumb-info text-center">
        <!-- <img src="images/logos/amf.png" class="breadcrumb-logo"> -->
        <h2>Solutions</h2>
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
                <li>Solutions</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- <section class="banner-breadcrumb-area">
      <img src="images/breadcrumb/solutions-bg.jpg" class="breadcrumb-img">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="banner-breadcrumb-info text-center">
              <h2>Our Principles</h2>
              <div class="breadcrumb">
                <ul>
                  <li><a href="index.html">Home</a></li>
                  <li>Solutions</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section> -->
    @if($fetch_solution_details->solution_title != NULL)
    <section class="leader-area">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="heading text-center">
              <h2>{{$fetch_solution_details->solution_title}}</h2>
              @if($fetch_solution_details->short_desc != NULL)
              <p>{{$fetch_solution_details->short_desc}}</p>
              @endif
            </div>
            @if($fetch_solution_details->description != NULL)
            <div class="leader-text">
             
             {!! $fetch_solution_details->description !!} 
              
            </div>
            @endif
            <div class="vertical-line"></div>
          </div>
        </div>
      </div>
    </section>
    @endif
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
            
        @foreach($fetch_all_brands as $all_brands)
            <div class="col-md-4 col-sm-6">
            <div class="solution-item-box">
              <div class="solution-img">
                <img src="{{asset('public/product_brands/image/logo')}}/{{$all_brands->logo_img_src}}" class="img-responsive">
              </div>
              <div class="solution-text">
                <a href="{{route('brand_details_show')}}/{{$all_brands->slug}}">
                  <h3>{{$all_brands->title}}</h3>
                </a>
                <h6>{{$all_brands->description}}</h6>
              </div>
              <div class="box-projects-arrow">
                <a href="{{route('brand_details_show')}}/{{$all_brands->slug}}"><span class="button-text">Know More </span></a>
                <i class="fa fa-arrow-right"></i>
              </div>
              <!-- <button class="btn">Know More <i class="fa fa-arrow-right"></i></button> -->
            </div>
          </div>
        @endforeach
         
          
        </div>
      </div>
    </section>
@endsection