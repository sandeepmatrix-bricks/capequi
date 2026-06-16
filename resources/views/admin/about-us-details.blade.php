@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>About us Details</h4>
                            
                            
                        </div>
                        <form method="post"
                            action="{{ route('admin.about_us_details_update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3 mt-3 w-100">
                                                <label> Title</label>
                                                <input type="text" class="form-control" name="about_us_title" value="{{$fetch_about_us_details->title}}">
                                                
                                                
                                            </div>
                                        </div>
                                        <br>
                                        <div class="col-md-12">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Description</label>
                                                <textarea class="form-control" name="description" id="editor">{!! $fetch_about_us_details->description !!}</textarea>
                                                
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Count Title1</label>
                                                <input type="text" class="form-control" name="count_title1" value="{{$fetch_about_us_details->count_title1}}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Count Title2</label>
                                                <input type="text" class="form-control" name="count_title2" value="{{$fetch_about_us_details->count_title2}}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Count Title3</label>
                                                <input type="text" class="form-control" name="count_title3" value="{{$fetch_about_us_details->count_title3}}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Count Title4</label>
                                                <input type="text" class="form-control" name="count_title4" value="{{$fetch_about_us_details->count_title4}}">
                                                
                                                
                                            </div>
                                        </div>
                                        </div>
                                        <br>
                                        <div class="row">
                                        <div class="col-md-3">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>count Description1</label>
                                                <textarea class="form-control" name="count_description1">{{$fetch_about_us_details->count_description1}}</textarea>
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>count Description2</label>
                                                <textarea class="form-control" name="count_description2" value="">{{$fetch_about_us_details->count_description2}}</textarea>
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>count Description3</label>
                                                <textarea class="form-control" name="count_description3" value="">{{$fetch_about_us_details->count_description3}}</textarea>
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>count Description4</label>
                                                <textarea class="form-control" name="count_description4" value="">{{$fetch_about_us_details->count_description4}}</textarea>
                                                
                                                
                                            </div>
                                        </div>
                                        </div>
                                        <br>
                                        <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Below Description</label>
                                                <textarea class="form-control" name="main_description" id="editor1" value="">{!! $fetch_about_us_details->main_description !!}</textarea>
                                                
                                                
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