@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>About us Portfolio</h4>
                            
                            
                        </div>
                        <form method="post"
                            action="{{ route('admin.about_us_portfolio_update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3 mt-3 w-100">
                                                    <label> Image 1</label>
                                                    <input type="file" class="form-control" name="image1_upload" >
                                                    <input type="hidden" class="form-control" name="old_image1_upload" values="{{$fetch_about_us_details->image1_upload}}">
                                                    <img src="{{asset('public/about-us/images')}}/{{$fetch_about_us_details->image1_upload}}" style="width:40% !important;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3 mt-3 w-100">
                                                    <label> Image 2</label>
                                                    <input type="file" class="form-control" name="image2_upload">
                                                    <input type="hidden" class="form-control" name="old_image2_upload" values="{{$fetch_about_us_details->image2_upload}}">
                                                    <img src="{{asset('public/about-us/images')}}/{{$fetch_about_us_details->image2_upload}}" style="width:40% !important;">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3 mt-3 w-100">
                                                    <label> Icon1</label>
                                                    <input type="file" class="form-control" name="icon1_upload">
                                                    <input type="hidden" class="form-control" name="old_icon1_upload" values="{{$fetch_about_us_details->icon1_upload}}">
                                                    <img src="{{asset('public/assets/frontend/images/icons')}}/{{$fetch_about_us_details->icon1_upload}}" style="width:20% !important;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3 mt-3 w-100">
                                                    <label> Title 1</label>
                                                    <input type="text" class="form-control" name="title1" value="{{$fetch_about_us_details->title1}}">
                                                    
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3 mt-3 w-100">
                                                    <label> Icon2</label>
                                                    <input type="file" class="form-control" name="icon2_upload">
                                                    <input type="hidden" class="form-control" name="old_icon2_upload" values="{{$fetch_about_us_details->icon2_upload}}">
                                                    <img src="{{asset('public/assets/frontend/images/icons')}}/{{$fetch_about_us_details->icon2_upload}}" style="width:20% !important;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3 mt-3 w-100">
                                                    <label> Title 2</label>
                                                    <input type="text" class="form-control" name="title2" value="{{$fetch_about_us_details->title2}}">
                                                    
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Description1</label>
                                                <textarea class="form-control" name="description" id="editor">{!! $fetch_about_us_details->description !!}</textarea>
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Description2</label>
                                                <textarea class="form-control" name="description2" id="editor2">{!! $fetch_about_us_details->description2 !!}</textarea>
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Short Desc</label>
                                                <textarea class="form-control" name="description2" id="editor2">{!! $fetch_about_us_details->short_desc !!}</textarea>
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-md btn-info" type="submit" name="submit"
                                                style="margin-top:19%;">Update </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection