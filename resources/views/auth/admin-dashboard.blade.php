@extends('auth.dashboard')

@section('content')

<div id="wrapper">
    <div class="row small-spacing">
        <div class="col-sm-6 col-lg-3 col-xs-12">
            <div class="box-content">
                <h4 class="box-title text-orange">Total Brands</h4>
                <div class="content widget-stat">
                    <div id="traffic-sparkline-chart-3" class="left-content" style="height: 49px;"></div>
                    <div class="right-content">
                    
                        @php 
                        $fetch_brand_count = DB::table('products_brands')
                                            ->get()
                        @endphp
                        <h2 class="counter text-danger">{{$fetch_brand_count->count()}}</h2>
                        {{-- <p class="text text-danger">Some text here</p> --}}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 col-xs-12">
            <div class="box-content">
                <h4 class="box-title text-info">Applications</h4>
                <div class="content widget-stat">
                    <div id="traffic-sparkline-chart-1" class="left-content margin-top-15"></div>
                    <div class="right-content">
                        @php 
                        $fetch_brand_count1 = DB::table('products_application')
                                            ->get()
                        @endphp
                        <h2 class="counter text-info">{{$fetch_brand_count1->count()}}</h2>
                        {{-- <p class="text text-info">Some text here</p> --}}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 col-xs-12">
            <div class="box-content">
                <h4 class="box-title text-info">Categories</h4>
                <div class="content widget-stat">
                    <div id="traffic-sparkline-chart-1" class="left-content margin-top-15"></div>
                    <div class="right-content">
                        @php 
                        $fetch_brand_count2 = DB::table('products_category')
                                            ->get()
                        @endphp
                        <h2 class="counter text-info">{{$fetch_brand_count2->count()}}</h2>
                        {{-- <p class="text text-info">Some text here</p> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>
@endsection