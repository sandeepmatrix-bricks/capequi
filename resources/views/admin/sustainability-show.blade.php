@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Sustainability</h4>
                            
                            
                        </div>
                        <form method="post"
                            action="{{ route('sustainability_admin_update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label> Image Upload</label>
                                                <input type="file" class="form-control" name="image_upload1">
                                                <input type="hidden" class="form-control" name="old_image_upload1" value="{{$fetch_sustainability->image_upload1}}">
                                                <img src="{{asset('public/assets/frontend/images/sustaibility')}}/{{$fetch_sustainability->image_upload1}}" style="width:50% !important;">
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Description</label>
                                                <textarea class="form-control" id="editor" name="description1" >{!! $fetch_sustainability->description1 !!}</textarea>
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Description</label>
                                                <textarea class="form-control" id="editor1" name="description2" >{!! $fetch_sustainability->description2 !!}</textarea>
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label> Image Upload</label>
                                                <input type="file" class="form-control" name="image_upload2">
                                                <input type="hidden" class="form-control" name="old_image_upload2" value="{{$fetch_sustainability->image_upload2}}">
                                                <img src="{{asset('public/assets/frontend/images/sustaibility')}}/{{$fetch_sustainability->image_upload2}}" style="width:50% !important;">
                                                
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