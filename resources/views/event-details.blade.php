@extends('auth.app')

@section('content')
<section class="banner-product-wrap">
      <div class="banner-product-img">
        <img src="{{asset('public/assets/frontend/images/breadcrumb/1733204213-career-banner.webp')}}" class="img-responsive">
      </div>
      <div class="banner-product-breadcrumb-info text-center">
        <!-- <img src="images/logos/amf.png" class="breadcrumb-logo"> -->
        <h2>Events & News</h2>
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
                <li>Events & News</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>


    <section class="blog-detail-area">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="blog-title-box">
              <h2>{{ $fetch_event_details->description }}</h2>
              <h6>{{$fetch_event_details->event_date}}</h6>
              {!! $fetch_event_details->main_description !!}
              </div>
          </div>
        </div>
        <div class="row">
            @php
                $fetch_event_image = DB::table('event_image')
                                    ->where('event_id','=',$fetch_event_details->id)
                                    ->get();
            @endphp
            @if($fetch_event_image->count() >= 1)
                @foreach($fetch_event_image as $event_image)
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="single-portfolio-item">
                          <img src="{{asset('public/news-events')}}/{{$event_image->image_upload}}" class="img-fluid" alt="">
                          <div class="portfolio-hover">
                            <a class="image-popup-vertical-fit" href="{{asset('public/news-events')}}/{{$event_image->image_upload}}">
                              <i class="fa fa-plus"></i>
                            </a>
                            
                          </div>
                        </div>
                      </div> 
                @endforeach
            @endif
          
          
        </div>
      </div>
    </section>
@endsection