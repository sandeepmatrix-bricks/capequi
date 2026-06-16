@extends('auth.app')

@section('content')

<section class="banner-product-wrap">
      <div class="banner-product-img">
                @php
                    $fetch_banner_image = DB::table('inner_page_banners')
                                    ->where('page_title','=','careers')
                                    ->first();
                @endphp
                @if(isset($fetch_banner_image))
                    <img src="{{asset('public/assets/frontend/images/breadcrumb')}}/{{$fetch_banner_image->image_upload}}" class="img-responsive">
                    
                @else
                    <img src="{{asset('public/assets/frontend/images/breadcrumb/breadcrumb-bg.jpg')}}" class="img-responsive">
                @endif
      </div>
      <div class="banner-product-breadcrumb-info text-center">
        <!-- <img src="images/logos/amf.png" class="breadcrumb-logo"> -->
        <h2>Careers</h2>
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
                <li>Careers</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="community-area">
      <div class="container">
        <div class="community-area-inner section-spacing">
          <div class="section-content">
            <div class="section-title-wrapper">
              <div class="heading text-center" data-aos="fade-up" data-aos-duration="1000">
              <h2>GROW WITH US</h2>
              <p>We’re Your Partner in Your Success</p>
              @php 
              $fetch_grow_content = DB::table('grow_with_us')
                                ->where('id','=',1)
                                ->first();
              @endphp
              
            </div>
            </div>
            <div class="text-wrapper">
              <p>{{$fetch_grow_content->description}}</p>
              
            </div>
            <div class="gallery-wrapper-box">
              <div class="gallery-wrapper">
                  @php 
                    $fetch_grow_images1 = DB::table('grow_with_us_images')
                                        ->where('id','=',1)
                                        ->first();
                    $fetch_grow_images2 = DB::table('grow_with_us_images')
                                        ->where('id','=',2)
                                        ->first();
                    $fetch_grow_images3 = DB::table('grow_with_us_images')
                                        ->where('id','=',3)
                                        ->first();
                    $fetch_grow_images4 = DB::table('grow_with_us_images')
                                        ->where('id','=',4)
                                        ->first();
                  @endphp
                <div class="first">
                  <div class="thumb">
                    <img src="{{asset('public/careers/images')}}/{{$fetch_grow_images1->image_upload}}" data-aos="fade-left" data-aos-duration="1000" class="img-responsive">
                  </div>
                </div>
                <div class="second">
                  <div class="thumb">
                    <img src="{{asset('public/careers/images')}}/{{$fetch_grow_images2->image_upload}}" data-aos="fade-up" data-aos-duration="1000" class="img-responsive">
                  </div>
                </div>
                <div class="third">
                  <div class="thumb one">
                    <img src="{{asset('public/careers/images')}}/{{$fetch_grow_images3->image_upload}}" data-aos="fade-up" data-aos-duration="1000" class="img-responsive">
                  </div>
                  <div class="thumb two">
                    <img src="{{asset('public/careers/images')}}/{{$fetch_grow_images4->image_upload}}" data-aos="fade-down" data-aos-duration="1000" class="img-responsive">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="roles-area">
      <div class="container">
        <div class="roles-area-inner section-spacing">
          <div class="heading text-center" data-aos="fade-up" data-aos-duration="1000">
            <h2>Job Openings</h2>
            <p>We're currently hiring for this exciting position to join our dynamic team.</p>
          </div>
          <div class="roles-wrapper-box">
            <div class="roles-wrapper">
                @php 
                $fetch_jobs_opening = DB::table('job_openings')
                                    ->where('status','=',1)
                                    ->get();
                $i = 1;
                @endphp
                @foreach($fetch_jobs_opening as $job_opening)
                    <div class="has_fade_anim">
                        <a href="#apply">
                          <div class="role-item">
                            <span class="serial">0{{$i++}}</span>
                            <h3 class="title">{{$job_opening->position_name}}</h3>
                            <!--<p class="positions">(02 Open Roles)</p>-->
                            <span class="icon">
                              <img src="{{asset('public/assets/frontend/images/icons/right-up.png')}}" alt="icon">
                            </span>
                          </div>
                        </a>
                    </div>
                @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="process-area">
      <div class="container-fluid">
        <div class="process-area-inner section-spacing">
          <div class="heading text-center" data-aos="fade-up" data-aos-duration="1000">
            <h2>Life at Capequi</h2>
            <p>We thrive on collaboration to create impactful solutions that drive customer success.</p>
          </div>

          <div class="process-wrapper-box">
            <div class="process-wrapper">
              <div class="row">
                  @php
                    $fetch_life_at_capequi = DB::table('life_at_capequi')
                                            ->get();
                  @endphp
                  @foreach($fetch_life_at_capequi as $life_at_capequi)
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">          
                      <div class="process-box">
                        <div class="thumb">
                          <img class="show-light" src="{{asset('public/public/careers/images')}}/{{$life_at_capequi->image_upload}}" alt="process icon">
                        </div>
                        <div class="content">
                          <h3 class="title">{{$life_at_capequi->title}}</h3>
                        </div>
                      </div>
                    </div>
                  @endforeach
                
                
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="careers-wrap career-bg-bg" id="apply">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="careers-form-wrap">
              <div class="heading text-center" data-aos="fade-up" data-aos-duration="1000">
                <h2>Join Us</h2>
                <p>We’re open to associates.</p>
              </div>
              <div class="carrer-inner-form">
<form action="{{route('career_application_submit')}}" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                  <div class="form-group col-md-4">
                    <label>First Name <span style="color:red;">*</span></label>
                    <input type="text" name="first_name" class="form-control" required="">
                    @error('first_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group col-md-4">
                    <label>Last Name <span style="color:red;">*</span></label>
                    <input type="text" name="last_name" class="form-control" required="">
                    @error('last_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group col-md-4">
                    <label>Email <span style="color:red;">*</span></label>
                    <input type="email" name="email_id" class="form-control" required="">
                    @error('email_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group col-md-4">
                    <label>Phone Number <span style="color:red;">*</span></label>
                    <input type="text" name="phone_number" class="form-control" required="">
                    @error('phone_number')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group col-md-4">
                    <label>City <span style="color:red;">*</span></label>
                    <input type="text" name="city" class="form-control" required="">
                    @error('city')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group col-md-4">
                    <label>Position Applying For <span style="color:red;">*</span></label>
                    @php
                        $fetch_job_openings = DB::table('job_openings')
                                            ->where('status','=',1)
                                            ->get();
                    @endphp
                    <select name="position_name" class="form-control">
                        @foreach($fetch_job_openings as $job_openings)
                        <option value="{{$job_openings->position_name}}">{{$job_openings->position_name}}</option>
                        @endforeach
                    </select>
                    @error('position_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group col-md-12">
                    <label>Your Intro? &amp; Why should we hire you?</label>
                    <textarea class="form-control" name="intro"></textarea>
                  </div>
                  <div class="form-group col-md-12">
                    <label>Attach your resume <span style="color:red;">*</span></label>
                    <input type="file" name="document_src" class="form-control" accept=".pdf, .doc, .docx" required="">
                     @error('document_src')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="g-recaptcha mb-3" data-sitekey="6Le21pYrAAAAANoutMW4QcAytLnnz7WvyL7LwfdG"></div>
                  <div class="form-group text-center col-md-12">
                    <button type="submit" name="submit" class="btn">Submit</button>
                  </div>
                </form>
                
                <script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
    document.querySelector('form').addEventListener('submit', function (e) {
        var recaptcha = grecaptcha.getResponse();
        if (recaptcha.length === 0) {
            e.preventDefault();
            alert("Please complete the reCAPTCHA before submitting.");
        }
    });
</script>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection