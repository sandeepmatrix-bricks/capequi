@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Furnace</h4>
                            <a href="{{ route('product_application_furnace_edit_update') }}">
                            <button class="btn btn-sm btn-info"
                                                style="margin-top: -6%;margin-left: 437px;">Back </button></a>
                        </div>
                        <form method="post"
                            action="{{ route('product_application_furnace_edit_update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="application_id" value="12">
                            <input type="hidden" name="furnace_id" value="{{$fetch_application_furnace->id}}">
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Image Upload</label>
                                                <input type="file" class="form-control" name="image_upload">
                                                <input type="hidden" name="old_image_upload" value="{{$fetch_application_furnace->image_upload}}">
                                                <img src="{{asset('public/application/furnace')}}/{{$fetch_application_furnace->image_upload}}" style="width:50% !important;">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Description</label>
                                                <textarea class="form-control" id="editor" name="description">{!! $fetch_application_furnace->description !!}</textarea>
                                                
                                                
                                                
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