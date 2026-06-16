@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Contact us Details</h4>
                            
                            
                        </div>
                        <form method="post"
                            action="{{ route('admin.admin_contact_us_update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label> Image 1</label>
                                                <input type="file" class="form-control" name="image1_upload" >
                                                <input type="hidden" class="form-control" name="old_image1_upload" value="{{$fetch_contact_details->image1_upload}}">
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label> Image 2</label>
                                                <input type="file" class="form-control" name="image2_upload">
                                                <input type="hidden" class="form-control" name="old_image2_upload" value="{{$fetch_contact_details->image2_upload}}">
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                               <img src="{{asset('public/about-us')}}/{{$fetch_contact_details->image1_upload}}" style="width:50% !important;"> 
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                
                                                <img src="{{asset('public/about-us')}}/{{$fetch_contact_details->image2_upload}}" style="width:50% !important;"> 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Address</label>
                                                <input type="text" class="form-control" name="address" value="{{$fetch_contact_details->address}}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Map URL</label>
                                                <input type="text" class="form-control" name="map_url" value="{{$fetch_contact_details->map_url}}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Contact Email1</label>
                                                <input type="text" class="form-control" name="contact_email" value="{{$fetch_contact_details->contact_email}}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Contact Email2</label>
                                                <input type="text" class="form-control" name="contact_email2" value="{{$fetch_contact_details->contact_email2}}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Contact Phone1</label>
                                                <input type="text" class="form-control" name="contact_phone" value="{{$fetch_contact_details->contact_phone}}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Contact Phone2</label>
                                                <input type="text" class="form-control" name="contact_phone2" value="{{$fetch_contact_details->contact_phone2}}">
                                                
                                                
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