@extends('auth.app')

@section('content')

<section class="banner-product-wrap">
      <div class="banner-product-img">
            @php
                    $fetch_banner_image = DB::table('inner_page_banners')
                                    ->where('page_title','=','sustainability')
                                    ->first();
            @endphp
            @if(isset($fetch_banner_image))
                <img src="{{asset('public/assets/frontend/images/breadcrumb')}}/{{$fetch_banner_image->image_upload}}" class="img-responsive">
            @else
                <img src="{{asset('public/assets/frontend/images/breadcrumb/sustainability-bg.jpg')}}" class="img-responsive">
            @endif
      </div>
      <div class="banner-product-breadcrumb-info text-center">
        <!-- <img src="images/logos/amf.png" class="breadcrumb-logo"> -->
        <h2>Sustainability</h2>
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
                <li>Sustainability</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    @php
    $fetch_sustainability = DB::table('sustainability')
                        ->where('id','=',1)
                        ->first();
    @endphp
    <section class="sustainability_page_sec">
      <div class="container">
        <div class="row">
          <div class="col-md-5">
            <div class="sustainability_img" data-aos="fade-right" data-aos-duration="1000">
              <img src="{{asset('public/assets/frontend/images/sustaibility')}}/{{$fetch_sustainability->image_upload1}}" class="img-responsive">
            </div>
          </div>
          <div class="col-md-7">
            <div class="sustainability_text" data-aos="fade-left" data-aos-duration="1000">
                {!! $fetch_sustainability->description1 !!}
            </div>
          </div>
        </div>
        <!--<div class="row mT50 sustainability_page_sec-two">-->
        <!--  <div class="col-md-7">-->
        <!--    <div class="sustainability_text" data-aos="fade-left" data-aos-duration="1000">-->
        <!--      <p>We strongly believe in providing sustainable solutions enabling safety on manufacturing floor, health and environmental safety. Our product portfolio is mindful about the importance of reducing industrial pollution, improving processes through reduction of lead time, process cost, cycle time and continuous improvement at every production stage.</p>-->
        <!--      <p>Our involvement across foundry processes as a whole allows us to be aware of entire processing cycle of industrial realities. We are therefore able to understand and assist in enhancing opportunities for optimisation of the products themselves – both as technological performance as well as savings in consumption and number of products used.</p>-->
        <!--      <p>Today, globally the focus of governments and Regulatory frameworks is increasing on Environmental Social Governance in terms of reporting and compliance mandates, carbon footprints, carbon pricing, vendor evaluation based on Carbon Border Adjustment Mechanism Regulations. Stringent environmental regulations are mandated on producers to declare what sustainability interventions have been utilised. </p>-->
        <!--      <p>We aim to support industries to align with the goals of ESG reporting and sustainability compliances through our products and solutions.</p>-->
        <!--    </div>-->
        <!--  </div>-->
        <!--  <div class="col-md-5">-->
        <!--    <div class="sustainability_img" data-aos="fade-right" data-aos-duration="1000">-->
        <!--      <img src="{{asset('public/assets/frontend/images/sustaibility/sustainability-img.jpg')}}" class="img-responsive">-->
        <!--    </div>-->
        <!--  </div>-->
        <!--</div>-->
      </div>
    </section>
    
   

    <!--<div class="about-section-area about-section-area-two">-->
    <!--  <div class="container">-->
    <!--    <div class="row">-->
    <!--      <div class="col-lg-5">-->
    <!--        <div class="about-img">-->
    <!--          <img src="images/home/careersimage.jpg" class="img-responsive">-->
    <!--        </div>-->
    <!--      </div>-->
    <!--      <div class="col-lg-7">-->
    <!--        <div class="about-text" data-aos="fade-up" data-aos-duration="1000">-->
    <!--          <div class="heading text-left" >-->
    <!--            <h2>Sustainability </h2>-->
    <!--            <p>Empowering Industries with Green, Future-Ready Technologies</p>-->
    <!--          </div>-->
    <!--          <p>ESG-focused sustainability reporting is now a priority, with emphasis on reducing carbon footprints, saving energy, and improving process efficiencies. The industry aligns raw materials and production processes with the latest climate science, using targets and KPIs to drive emission reductions.</p>-->
    <!--          <p>Our products integrate renewable raw materials, meeting sustainability goals and regulations. Backed by strong R&D, we deliver customized, next-generation eco-products for diverse industrial applications.</p>-->
    <!--          <a href="sustainability.html"><button class="btn">Know More</button></a>-->

    <!--        </div>-->
    <!--      </div>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</div>-->


@endsection