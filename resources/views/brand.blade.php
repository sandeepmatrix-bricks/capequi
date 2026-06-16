@extends('auth.app')

@section('content')

<section class="banner-product-wrap new-banner-product-wrap">
      <div class="banner-product-img">
        <img src="{{asset('public/assets/frontend/images/breadcrumb/product-bg.jpg')}}" class="img-responsive">
      </div>
      <div class="banner-product-breadcrumb-info text-center">
@if(!empty($fetch_brand_details->logo_img_src))
    <img src="{{ asset('public/product_brands/image/logo/' . $fetch_brand_details->logo_img_src) }}" 
         class="breadcrumb-logo" 
         alt="{{ $fetch_brand_details->title ?? 'Brand Logo' }}">
@endif
        <h2>{{$fetch_brand_details->title}}</h2>
        <h6>{!! $fetch_brand_details->description !!}</h6>
      </div>
    </section>

    <section class="breadcrumb-new-wrap">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="breadcrumb">
              <ul>
                <li><a href="{{url('/')}}">Home</a></li>
                <li>Products</li>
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
              <img src="images/logos/amf.png" class="breadcrumb-logo">
              <h2>Aluminum Martigny by Capequi</h2>
              <h6>Products, materials and equipment for non-ferrous foundries</h6>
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
    <div class="clearfix"></div>

    <section class="product-detail-descr-area">
      <div class="container">
        <div class="row">
          <!-- <div class="col-md-12">
            <img src="images/logos/amf.png" class="img-responsive">
          </div> -->
          <div class="col-md-12">
            <div class="product-detail-descr-text">
              {!! $fetch_brand_details->short_desc !!}
              </div>
          </div>
        </div>
      </div>
    </section>
    
 @if($fetch_brand_properties->count() >= 1 || $fetch_brand_advantages->count() >= 1)
    <section class="properties-area">
      <div class="container">
        <div class="row">
            @if($fetch_brand_properties->count() >= 1)
              <div class="col-lg-12">
                    @if($fetch_brand_details->id == 8)
                        
                        <div class="heading">
                          <h2><span>HPDC BY GEFOND IS INNOVATION</span></h2>
                        </div>
                    @elseif($fetch_brand_details->id == 12)
                        <div class="heading">
                          <h2><span>Areas</span></h2>
                        </div>
                    @endif
                <ul class="listing-two">
                    @foreach($fetch_brand_properties as $brand_properties)
                        <li>{{$brand_properties->property_name}}</li>
                    @endforeach
                  
                </ul>
              </div>
            @endif
            @if($fetch_brand_advantages->count() >= 1)
                  <div class="col-lg-12 mT60">
                        @if($fetch_brand_details->id == 8)
                            
                            <div class="heading">
                              <h2><span>HPDC BY GEFOND IS SAVING</span></h2>
                            </div>
                        @else
                            <div class="heading">
                              <h2><span>Advantages</span>  </h2>
                            </div>
                        
                        @endif
                    <ul class="listing-two">
                        @foreach($fetch_brand_advantages as $brand_advantages)
                            <li>{{$brand_advantages->advantage_name}}</li>
                        @endforeach
                      
                    </ul>
                  </div>
          @endif
        </div>
      </div>
    </section>
@endif
    @if($fetch_brand_accordians->count() >= 1)
    <section class="faqs-wrap">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-sm-12">
            <div class="faq-1">          
              <div class="mt-accordion acc-bg-white" id="accordion1">
                @foreach($fetch_brand_accordians as $brand_accordians)
                <div class="panel mt-panel">
                  <div class="acod-head">
                    <h4 class="acod-title">
                      <a data-toggle="collapse" href="#collapse{{$brand_accordians->id}}" data-parent="#accordion1" aria-expanded="false" class="collapsed"> 
                        {{$brand_accordians->accordian_name}}
                        <span class="indicator"><i class="fa fa-plus"></i></span>
                      </a>
                    </h4>
                  </div>
             
                  <div id="collapse{{$brand_accordians->id}}" class="acod-body collapse" aria-expanded="false">
                    @php
                      $accordionBrandTitle = ''; // Ensure it's empty before setting it
                       if($brand_accordians->layout == 1)
                       {
                       $fetch_accordian_content = DB::table('accordian_details')
                                                ->where('accordian_id','=',$brand_accordians->id)
                                                ->where('layout','=',1)
                                                ->first();
                                                
                        
                        if ($fetch_accordian_content) {
                            $brand = DB::table('products_brands')
                                ->where('id', '=', $fetch_accordian_content->brand_id) 
                                ->first();
                            $accordionBrandTitle = $brand->title ?? null; 
                            
                            // Fetch the corresponding accordian name from the brand_accordians table
                            $accordian_name = DB::table('brand_accordians')
                                ->where('id', '=', $brand_accordians->id)
                                ->value('accordian_name');
                            
                        } 
                        
                      
        
                    @endphp
                    @if(isset($fetch_accordian_content))
                    <div class="acod-content">
                      <div class="row">
                        <div class="col-md-6">
                            <div class="product-accord-text">
                                {!! $fetch_accordian_content->sec1_desc !!}
                            </div>
                        </div>
                        <div class="col-md-6">
                          <div class="product-accord-img">
                            <img src="{{asset('public/product_brands/image/accordians')}}/{{$fetch_accordian_content->sec2_image}}" class="img-responsive height100">
                          </div>
                        </div>
                        <div class="col-md-12">
                            {!! $fetch_accordian_content->full_content_desc !!}
                          
                        </div>
                        @if($fetch_accordian_content->broucher_upload != '')
                        <div class="col-md-12">
                          <a class="btn" data-toggle="modal" data-target="#downloadmodal" data-title="{{ $accordionBrandTitle }}" data-accordian="{{ $accordian_name ?? '' }}">Download Data Sheet</a>
                        </div>
                        @endif
                      </div>
                    </div>
                    @endif
                    @php }elseif($brand_accordians->layout == 2){ 
                        $fetch_accordian_content = DB::table('accordian_details')
                                                ->where('accordian_id','=',$brand_accordians->id)
                                                ->where('layout','=',2)
                                                ->first();
                    
                    @endphp
                    <div class="acod-content">
                      <div class="row">
                        <div class="col-md-12">
                          <div class="product-accord-text">
                            @if(isset($fetch_accordian_content))
                            {!! $fetch_accordian_content->main_desc !!}
                            @endif
                          </div>
                        </div>
                        
                        @if($fetch_accordian_content->broucher_upload != '')
                        <div class="col-md-12">
                          <a class="btn" data-toggle="modal" data-target="#downloadmodal">Download Data Sheet</a>
                        </div>
                        @endif
                      </div>
                    </div>
                    @php }elseif($brand_accordians->layout == 3){ 
                            $fetch_accordian_content = DB::table('accordian_details')
                                                ->where('accordian_id','=',$brand_accordians->id)
                                                ->where('layout','=',3)
                                                ->first();
                    @endphp
                    <div class="acod-content">
                      <div class="row">
                          @if($fetch_accordian_content->accordian_id == 12)
                          <div class="col-md-12">
                          @else
                          <div class="col-md-8">
                          @endif
                        
                          <div class="product-accord-img">
                            {!! $fetch_accordian_content->sec1_desc !!}
                          </div>
                        </div>
                        @if($fetch_accordian_content->accordian_id != 12)
                        <div class="col-md-4">
                          <div class="product-accord-img">
                            <img src="{{asset('public/product_brands/image/accordians')}}/{{$fetch_accordian_content->sec2_image}}" class="img-responsive">
                          </div>
                        </div>
                        @endif
                        @if($fetch_accordian_content->broucher_upload != '')
                        <div class="col-md-12">
                          <a class="btn" data-toggle="modal" data-target="#downloadmodal">Download Data Sheet</a>
                        </div>
                        @endif
                      </div>
                    </div>
                    @php }elseif($brand_accordians->layout == 4){ 
                            $fetch_accordian_content = DB::table('accordian_details')
                                                ->where('accordian_id','=',$brand_accordians->id)
                                                ->where('layout','=',4)
                                                ->first();
                    @endphp
                    <div class="acod-content">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="product-accord-img">
                            <img src="{{asset('public/product_brands/image/accordians')}}/{{$fetch_accordian_content->sec2_image}}" class="img-responsive">
                          </div>
                        </div>
                        <div class="col-md-6">
                            <div class="product-accord-text">
                                {!! $fetch_accordian_content->sec1_desc !!}
                            </div>
                        </div>
                        @if($fetch_accordian_content->broucher_upload != '')
                        <div class="col-md-12">
                          <a class="btn" data-toggle="modal" data-target="#downloadmodal">Download Data Sheet</a>
                        </div>
                        @endif
                      </div>
                    </div>
                    @php }elseif($brand_accordians->layout == 5){ 
                            $fetch_accordian_content = DB::table('accordian_details')
                                                ->where('accordian_id','=',$brand_accordians->id)
                                                ->where('layout','=',5)
                                                ->get();
                    @endphp
                    <div class="acod-content">
                      <div class="row">
                          @foreach($fetch_accordian_content as $accordian_content)
                        <div class="col-md-6">
                          <div class="product-accord-img">
                            <img src="{{asset('public/product_brands/image/accordians')}}/{{$accordian_content->sec2_image}}" class="img-responsive">
                          </div>
                            <div class="product-accord-text">
                                {!! $accordian_content->sec1_desc !!}
                            
                            </div>
                            
                          <div class="accord-two-btn">
                              @if($accordian_content->broucher_upload != '')
                                <a class="btn" data-toggle="modal" data-target="#downloadmodal">Download Data Sheet</a>
                            @endif
                            @if($accordian_content->spec_upload != '')
                                <a class="btn" data-toggle="modal" data-target="#downloadmodal">Download Spec Sheet</a>
                            @endif
                          </div>
                        </div>
                        
                        @endforeach
                      </div>
                    </div>
                    @php }elseif($brand_accordians->layout == 6){ 
                            $fetch_accordian_content = DB::table('accordian_details')
                                                ->where('accordian_id','=',$brand_accordians->id)
                                                ->where('layout','=',6)
                                                ->first();
                    @endphp
                        <div class="acod-content">
                          <div class="row">
                            <div class="col-md-6">
                              <div class="product-accord-img">
                                {!! $fetch_accordian_content->sec1_desc !!}
                              </div>
                            </div>
                            <div class="col-md-3">
                              <div class="product-accord-img">
                                <img src="{{asset('public/product_brands/image/accordians')}}/{{$fetch_accordian_content->sec2_image}}" class="img-responsive">
                              </div>
                            </div>
                            <div class="col-md-3">
                              <div class="product-accord-img">
                                <img src="{{asset('public/product_brands/image/accordians')}}/{{$fetch_accordian_content->sec2_image2 }}" class="img-responsive">
                              </div>
                            </div>
                            @if($fetch_accordian_content->broucher_upload != '')
                            <div class="col-md-12">
                              <a class="btn" data-toggle="modal" data-target="#downloadmodal">Download Data Sheet</a>
                            </div>
                            @endif
                          </div>
                        </div>
                    @php }elseif($brand_accordians->layout == 7){ 
                            $fetch_accordian_content = DB::table('accordian_details')
                                                ->where('accordian_id','=',$brand_accordians->id)
                                                ->where('layout','=',7)
                                                ->first();
                    @endphp
                        <div class="acod-content">
                          <div class="row">
                              @if(isset($fetch_accordian_content->main_sec_desc))
                              <div class="col-md-6">
                              <div class="product-accord-img">
                                {!! $fetch_accordian_content->main_sec_desc !!}
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="product-accord-img">
                                <img src="{{asset('public/product_brands/image/accordians')}}/{{$fetch_accordian_content->main_sec_image}}" class="img-responsive">
                              </div>
                            </div>
                            @endif
                            <div class="col-md-8">
                              <div class="product-accord-img">
                                {!! $fetch_accordian_content->sec1_desc !!}
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="product-accord-img">
                                <img src="{{asset('public/product_brands/image/accordians')}}/{{$fetch_accordian_content->sec2_image}}" class="img-responsive">
                              </div>
                            </div>
                            <div class="col-md-8">
                              <div class="product-accord-img">
                                {!! $fetch_accordian_content->sec1_desc1 !!}
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="product-accord-img">
                                <img src="{{asset('public/product_brands/image/accordians')}}/{{$fetch_accordian_content->sec2_image2}}" class="img-responsive">
                              </div>
                            </div>
                            <div class="col-md-8">
                              <div class="product-accord-img">
                                {!! $fetch_accordian_content->sec1_desc2 !!}
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="product-accord-img">
                                <img src="{{asset('public/product_brands/image/accordians')}}/{{$fetch_accordian_content->sec2_image3}}" class="img-responsive">
                              </div>
                            </div>
                            
                            @if($fetch_accordian_content->broucher_upload != '')
                            <div class="col-md-12">
                              <a class="btn" data-toggle="modal" data-target="#downloadmodal">Download Data Sheet</a>
                            </div>
                            @endif
                          </div>
                        </div>
                    
                    @php } @endphp
                  </div>
                </div>
                @endforeach

              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    @endif

    <section class="download-brochure-area">
        @php
            $downloadBrandTitle = $fetch_brand_details->title; 
        @endphp
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="donwload-text">
              <h3>For more information, kindly download brochure.</h3>
              <a class="btn" data-toggle="modal" data-target="#downloadmodal" data-title="{{ $downloadBrandTitle }}">Download Data Sheet</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="contact-form-product-wrap">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="contact-form-product-form-wrap">
              <div class="heading text-center aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                <h2>Get in touch</h2>
                <p>Let us help you find exactly what you’re looking for!</p>
              </div>
              <div class="carrer-inner-form">
                <form action="{{route('get_in_touch_submit')}}" method="post">
                    {{csrf_field()}}
                  <div class="form-group col-md-6">
                    <label>Name <span>*</span></label>
                    <input type="text" name="full_name" class="form-control" required="">
                    @error('full_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group col-md-6">
                    <label>Email <span>*</span></label>
                    <input type="email" name="email_id" class="form-control" required="">
                    @error('email_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group col-md-6">
                    <label>Phone Number <span>*</span></label>
                    <input type="text" name="phone_number" class="form-control" required="">
                    @error('phone_number')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group col-md-6">
                        <input type="hidden" name="title" value="{{ $fetch_brand_details->title }}" class="form-control" required>
                    </div>

                  <div class="form-group col-md-6">
                    <label>Location  <span>*</span></label>
                    <input type="text" name="location" class="form-control" required="">
                    @error('location')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group col-md-12">
                    <label>Message</label>
                    <textarea class="form-control" name="message_content"></textarea>
                  </div>
                  <div class="form-group text-center col-md-12">
                    <button type="submit" name="submit" class="btn">Submit</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <div id="downloadmodal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Download Datasheet</h4>
            </div>
            <div class="modal-body">
                <form id="downloadForm">
                    {{csrf_field()}}
                    <input type="hidden" id="brandTitle" name="brand_title" value="{{$fetch_brand_details->title}}"> 
                    <input type="hidden" id="accordianName" name="accordian_name" value=""> 
                    <div class="form-group col-md-6">
                        <label>Name <span>*</span></label>
                        <input type="text" name="name" class="form-control" required="">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Phone Number <span>*</span></label>
                        <input type="text" name="phone_no" class="form-control" required="">
                    </div>
                    <div class="form-group col-md-12">
                        <label>Email <span>*</span></label>
                        <input type="email" name="email" class="form-control" required="">
                    </div>
                    @if(isset($fetch_brand_details->broucher_upload))
                    <input type="hidden" name="brochure_download" id="brochure_download" class="form-control" value="{{$fetch_brand_details->broucher_upload}}">
                    @else
                    <input type="hidden" name="brochure_download" id="brochure_download" class="form-control" value="">
                    @endif
                    <div class="form-group text-center col-md-12">
                        <button type="button" id="submitForm" class="btn">Submit</button>
                    </div>
                </form>

                <!-- OTP Verification Section (Hidden Initially) -->
                <div id="otpSection" style="display:none;">
                    <div class="form-group col-md-12">
                        <label>Enter OTP <span>*</span></label>
                        <input type="text" id="otpInput" class="form-control" required="">
                        
                    </div>
                    <div class="form-group text-center col-md-12">
                        <button type="button" id="verifyOtp" class="btn">Verify OTP</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>

document.addEventListener("DOMContentLoaded", function () {
    $('#downloadmodal').on('show.bs.modal', function (e) {

        const button = $(e.relatedTarget); 
        const brandTitle = button.data('title'); 
        const accordianName = button.data('accordian'); 
        
        document.getElementById('brandTitle').value = brandTitle;
        document.getElementById('accordianName').value = accordianName;
    });
});

</script>
@endsection

