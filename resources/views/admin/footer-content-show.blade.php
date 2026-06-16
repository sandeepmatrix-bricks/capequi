@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Footer Details</h4>
                            
                            
                        </div>
                        <form method="post"
                            action="{{ route('admin.footer_content__updateshow') }}"
                            enctype="multipart/form-data">
                            @csrf
                            
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        
                                        <div class="col-md-12">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Description</label>
                                                <textarea class="form-control" name="description" id="editor">{!! $fetch_footer_content->description !!}</textarea>
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Linkedin URL</label>
                                                <input type="text" class="form-control" name="linkedin_url" value="{{ $fetch_footer_content->linkedin_url }}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>whatsapp URL</label>
                                                <input type="text" class="form-control" name="whatsapp_url" value="{{ $fetch_footer_content->whatsapp_url }}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Instagram URL</label>
                                                <input type="text" class="form-control" name="instagram_url" value="{{ $fetch_footer_content->instagram_url }}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Facebook URL</label>
                                                <input type="text" class="form-control" name="facebook_url" value="{{ $fetch_footer_content->facebook_url }}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Twitter URL</label>
                                                <input type="text" class="form-control" name="twitter_url" value="{{ $fetch_footer_content->twitter_url }}">
                                                
                                                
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