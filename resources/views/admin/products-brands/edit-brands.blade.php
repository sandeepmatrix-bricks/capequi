@extends('auth.dashboard')

@section('content')



<div class="content">
    <div class="row">
        <div class="col-lg-30">
            <div class="card" style="padding: 39px; margin-top: -36px; margin-right: 13px; margin-left: -12px;">
                <form method="post" action="{{ route('product_brands_update',$data_edit->id) }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="card-body">
                        <div class="box-content">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label>Banner Image <span class="text-danger"></span></label>
                                            <input type="file" class="form-control" name="banner_image"
                                            <input type="hidden" class="form-control" name="old_banner_image" value="{{$data_edit->banner_image}}">
                                            <input type="hidden" class="form-control" name="old_slug"
                                                value="{{$data_edit->slug}}">

                                            @if ($errors->has('title'))
                                            <span class="text-danger">{{ $errors->first('title') }}</span>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label>Brochure Upload</label>
                                            <input type="file" class="form-control" name="broucher_upload">
                                            <input type="hidden" class="form-control" name="old_broucher_upload" value="{{$data_edit->broucher_upload}}">
                                            

<br>@if($data_edit->broucher_upload != '' || $data_edit->broucher_upload != NULL)
                                            <span class="text-danger">{{$data_edit->broucher_upload}}</span>&nbsp;<a href="{{route('product_brands_brochure_remove')}}/{{$data_edit->id}}" class="btn btn-xs btn-danger">X</a>
    @endif                                        
                                        </div>
                                        <div class="col-md-6">
                                            <label>Title <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" placeholder="Title" id="title" name="title"
                                            value="{{ $data_edit->title }}">
                                            <input type="hidden" class="form-control" name="slug" id="slug"
                                                value="{{$data_edit->slug}}">
                                            <input type="hidden" class="form-control" name="old_slug"
                                                value="{{$data_edit->slug}}">

                                            @if ($errors->has('title'))
                                            <span class="text-danger">{{ $errors->first('title') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                           <img src="{{asset('public/assets/frontend/images/breadcrumb')}}/{{$data_edit->banner_image}}" style="display:none;"> 
                                        </div>
                                    </div>


                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Short Description <span class="text-danger"> *</span></label>
                                            <textarea class="form-control editor" name="description"
                                                placeholder="Enter Description">{{$data_edit->description}}</textarea>

                                            @if ($errors->has('description'))
                                            <span class="text-danger">{{ $errors->first('description') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
<div class="col-md-4">
    <div class="form-group row">
        <div class="col-md-12">
            <label>Brand-Logo</label>
            <input type="file" class="form-control" id="logo_img_src" name="logo_img_src" accept="image/*">
            <input type="hidden" name="old_logo_img_src" value="{{ $data_edit->logo_img_src }}">
            <input type="hidden" name="delete_logo_img" id="delete_logo_img" value="0"> {{-- hidden flag --}}

            @if ($errors->has('logo_img_src'))
                <span class="text-danger">{{ $errors->first('logo_img_src') }}</span>
            @endif

            @if ($data_edit->logo_img_src)
                <div class="image-preview position-relative d-inline-block mt-2" id="logo_img_preview">
                    <img src="{{ asset('public/product_brands/image/logo/' . $data_edit->logo_img_src) }}"
                         alt="Image" class="img-thumbnail" style="max-width: 120px;">

                    <!-- X icon -->
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0"
                            onclick="removeLogoImage()">✕</button>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function removeLogoImage() {
        document.getElementById('logo_img_preview').style.display = 'none'; // hide preview
        document.getElementById('delete_logo_img').value = 1; // mark for deletion
    }
</script>
                            </div>
                            <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Description <span class="text-danger"> *</span></label>
                                            <textarea class="form-control" name="short_desc" id="editor"
                                                placeholder="Enter Description">{!! $data_edit->short_desc !!}</textarea>

                                            @if ($errors->has('description'))
                                            <span class="text-danger">{{ $errors->first('description') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group row">
    <div class="col-md-12">
        <label>
            <input type="checkbox" name="other_product" value="1"
                {{ $data_edit->other_product == 1 ? 'checked' : '' }}>
            Other Product
        </label>
    </div>
</div>
                            <div class="form-group row">
                                <div class="col-md-12">
                                    <button type="submit" name="submit"
                                        class="btn btn-primary btn-sm waves-effect waves-light">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    


                </form>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const titleInput = document.getElementById("title");
        const slugInput = document.getElementById("slug");

        titleInput.addEventListener("input", function () {
            const titleValue = titleInput.value;
            const slugValue = titleValue
                .toLowerCase()
                .replace(/ /g, "-")
                .replace(/[^\w-]/g, "");

            slugInput.value = slugValue;
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const img_src = document.getElementById('logo_img_src');
        const img_preview = document.getElementById('logo_img_preview');

        img_src.addEventListener('change', function () {
            preview_image(logo_img_src, logo_img_preview);
        });



        function preview_image(input, preview) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.querySelector('img').setAttribute('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }


    });
</script>

<style>
    .image-preview {
        width: 100%;
        height: 200px;
        margin-top: 10px;
    }

    .image-preview img {
        max-width: 100%;
        max-height: 100%;
        border: 1px solid #ccc;
    }
</style>

@endsection