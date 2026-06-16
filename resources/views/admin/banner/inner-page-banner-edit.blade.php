@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Inner Page Banners</h4>
                            
                            
                        </div>
                        <form method="post"
                            action="{{ route('inner_page_banner_edit_update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="banner_id" value="{{$banner_id}}">
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Select Page</label>
                                                <select name="page_title" class="form-control">
                                                    <option value="about" <?php if($fetch_inner_page_banner->page_title == 'about'){ echo 'selected';} ?>>About</option>
                                                    <option value="solutions" <?php if($fetch_inner_page_banner->page_title == 'solutions'){ echo 'selected';} ?>>Solutions</option>
                                                    <option value="news_events" <?php if($fetch_inner_page_banner->page_title == 'news_events'){ echo 'selected';} ?>>News & Events</option>
                                                    <option value="careers" <?php if($fetch_inner_page_banner->page_title == 'careers'){ echo 'selected';} ?>>Careers</option>
                                                    <option value="contacts" <?php if($fetch_inner_page_banner->page_title == 'contacts'){ echo 'selected';} ?>>Contacts</option>
                                                    <option value="sustainability" <?php if($fetch_inner_page_banner->page_title == 'sustainability'){ echo 'selected';} ?>>Sustainability</option>
                                                </select>
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Image Upload</label>
                                                <input type="file" name="image_upload" class="form-control">
                                                <input type="hidden" name="old_image_upload" value="{{$fetch_inner_page_banner->image_upload}}">
                                                <img src="{{asset('public/assets/frontend/images/breadcrumb')}}/{{$fetch_inner_page_banner->image_upload}}">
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