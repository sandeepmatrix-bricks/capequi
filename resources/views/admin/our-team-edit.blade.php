@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Our Team</h4>
                            
                            
                        </div>
                        <form method="post"
                            action="{{ route('admin.about_us_our_team_update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="team_id" value="{{$fetch_our_team_details->id}}">
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label> Full Name</label>
                                                <input type="text" class="form-control" name="full_name" value="{{$fetch_our_team_details->full_name}}">
                                                
                                                
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Designation</label>
                                                
                                                <input type="text" class="form-control" name="designation" value="{{$fetch_our_team_details->designation}}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label> Image Upload</label>
                                                <input type="file" class="form-control" name="image_upload">
                                                <input type="hidden" name="old_image_upload" value="{{$fetch_our_team_details->image_upload}}">
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <img src="{{asset('public/about-us/our-team')}}/{{$fetch_our_team_details->image_upload}}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-md btn-info" type="submit" name="submit"
                                                style="margin-top:19%;">Update</button>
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