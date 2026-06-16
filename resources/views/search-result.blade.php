@extends('auth.app')

@section('content')
<section class="banner-product-wrap">
      <div class="banner-product-img">
        <img src="{{asset('public/assets/frontend/images/breadcrumb/contact-bg.jpg')}}" class="img-responsive">
      </div>
      <div class="banner-product-breadcrumb-info text-center">
        <!-- <img src="images/logos/amf.png" class="breadcrumb-logo"> -->
        <h2>Search Result</h2>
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
                <li>Search Result</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="search-result-wrap">
      <div class="container">
          
        
        <div class="row">
            @php 
            $currentUrl = url()->full(); 
            
            $url = $currentUrl;

            
            $parsed_url = parse_url($url);
            parse_str($parsed_url['query'], $query_params);
            
            
            $keyword = $query_params['keyword'];
            
            
            $formatted_keyword = str_replace('+', ' ', $keyword);
            
            
            
                $fetch_search_result = DB::table('products_brands')
                    ->where('short_desc', 'like', '%' . $formatted_keyword . '%')
                    ->where('status', 1)
                    ->get();

                $fetch_search_result1 = DB::table('products_application')
                    ->where('short_description', 'like', '%' . $formatted_keyword . '%')
                    ->orWhere('title', 'like', '%' . $formatted_keyword . '%')
                     ->where('status', 1)
                    ->get();
                $fetch_search_result2 = DB::table('solution_details')
                    ->where('description', 'like', '%' . $formatted_keyword . '%')
                    ->get();
                $fetch_search_result3 = DB::table('about_us_details')
                    ->where('description', 'like', '%' . $formatted_keyword . '%')
                    ->orWhere('title', 'like', '%' . $formatted_keyword . '%')
                    ->get();
                $fetch_search_result4 = DB::table('event_news')
                    ->where('description', 'like', '%' . $formatted_keyword . '%')
                    ->orWhere('title', 'like', '%' . $formatted_keyword . '%')
                    ->get();
                $fetch_search_result5 = DB::table('sustainability')
                    ->where('description1', 'like', '%' . $formatted_keyword . '%')
                    ->get();
@endphp

@if($fetch_search_result->isEmpty() && $fetch_search_result1->isEmpty() && $fetch_search_result2->isEmpty() && $fetch_search_result3->isEmpty() && $fetch_search_result4->isEmpty() && $fetch_search_result5->isEmpty())
    <div class="col-md-12">
        <div class="single-search-result">
            <h3>No Result Found</h3>
        </div>
    </div>
@else
    @if($fetch_search_result->count() > 0)
     <div class="col-md-12">
        <h3>Product By Brands</h3>
        </div>
        @foreach($fetch_search_result as $search_result)
            <div class="col-md-12">
                <a href="{{ route('brand_details_show', $search_result->slug) }}">
                    <div class="single-search-result">
                        <h3>{{ $search_result->title }}</h3>
                        <p>{{ $search_result->description }}</p>
                    </div>
                </a>
            </div>
        @endforeach
    @endif

    @if($fetch_search_result1->count() > 0)
     <div class="col-md-12">
        <h3>Product By Applications</h3>
        </div>
        @foreach($fetch_search_result1 as $search_result)
            <div class="col-md-12">
                <a href="{{ route('application_details_show', $search_result->slug) }}">
                    <div class="single-search-result">
                        <h3>{{ $search_result->title }}</h3>
                        <p>{{ $search_result->short_description }}</p>
                    </div>
                </a>
            </div>
        @endforeach
    @endif

    @if($fetch_search_result2->count() > 0)
        <h3>Solution Details</h3>
        @foreach($fetch_search_result2 as $search_result)
            <div class="col-md-12">
                <a href="{{ route('solutions_show') }}">
                    <div class="single-search-result">
                        <h3>{{ $search_result->solution_title }}</h3>
                    </div>
                </a>
            </div>
        @endforeach
    @endif

    @if($fetch_search_result3->count() > 0)
        <h3>About Us</h3>
        @foreach($fetch_search_result3 as $search_result)
            <div class="col-md-12">
                <a href="{{ route('about_us_show') }}">
                    <div class="single-search-result">
                        <h3>{{ $search_result->title }}</h3>
                    </div>
                </a>
            </div>
        @endforeach
    @endif

    @if($fetch_search_result4->count() > 0)
        <h3>Event News</h3>
        @foreach($fetch_search_result4 as $search_result)
            <div class="col-md-12">
                <a href="{{ route('news_events_details_show', $search_result->slug) }}">
                    <div class="single-search-result">
                        <h3>{{ $search_result->title }}</h3>
                    </div>
                </a>
            </div>
        @endforeach
    @endif

    @if($fetch_search_result5->count() > 0)
        <h3>Sustainability</h3>
        @foreach($fetch_search_result5 as $search_result)
            <div class="col-md-12">
                <a href="{{ route('sustainability_show') }}">
                    <div class="single-search-result">
                        <h3>{!! $search_result->description1  !!}</h3>
                    </div>
                </a>
            </div>
        @endforeach
    @endif
@endif
        </div>
      </div>
    </section>
@endsection