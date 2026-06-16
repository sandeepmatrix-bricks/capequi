@extends('auth.app')

@section('content')
<section class="banner-product-wrap">
      <div class="banner-product-img">
            @php
                    $fetch_banner_image = DB::table('inner_page_banners')
                                    ->where('page_title','=','news_events')
                                    ->first();
            @endphp
            @if(isset($fetch_banner_image))
                
                <img src="{{asset('public/assets/frontend/images/breadcrumb')}}/{{$fetch_banner_image->image_upload}}" class="img-responsive">
            @else
                <img src="{{asset('public/assets/frontend/images/breadcrumb/events-bg.jpg')}}" class="img-responsive">
            @endif
      </div>
      <div class="banner-product-breadcrumb-info text-center">
        <!-- <img src="images/logos/amf.png" class="breadcrumb-logo"> -->
        <h2>News & Events </h2>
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
                <li>News & Events </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>


    <section class="blog-inner-area">
      <div class="container">
        <div class="row">
            @foreach($fetch_event_details as $event_details)
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <div class="blog-box">
                  <div class="item">
                    <div class="img"> 
                      <img src="{{ asset('public/event/image/' . $event_details->img_src) }}" alt=""> 
                    </div>
                    <div class="wrapper">
                      <div class="date"> <a href="{{route('news_events_details_show')}}/{{ $event_details->slug }}">{{ $event_details->title }}</a> </div>
                      <div class="con">
                        <div class="category"> 
                          <a href="{{route('news_events_details_show')}}/{{ $event_details->slug }}"><i class="fa fa-map-marker"></i>{{ $event_details->location }}</a> 
                          
                        </div>
                        <div class="btext"> 
                          <a href="{{route('news_events_details_show')}}/{{ $event_details->slug }}">{!! $event_details->description !!}</a> 
                        </div> 
                        <a href="{{route('news_events_details_show')}}/{{ $event_details->slug }}" class="icon-btn"><i class="fa fa-angle-right"></i></a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          @endforeach
          
        </div>
      </div>
    </section>

@endsection