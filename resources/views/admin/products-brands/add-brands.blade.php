@extends('auth.dashboard')

@section('content')


<div class="content">
    <div class="row">
        <div class="col-lg-30">
            <div class="card" style="padding: 39px; margin-top: -36px; margin-right: 13px; margin-left: -12px;">
                <form method="post" action="{{ route('product_brands_store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="box-content">
                            <div class="row">
                                <div class="col-md-6">
                                            <label>Banner Image <span class="text-danger"> *</span></label>
                                            <input type="file" class="form-control" name="banner_image"
                                            <input type="hidden" class="form-control" name="old_banner_image" value="">
                                            

                                            @if ($errors->has('title'))
                                            <span class="text-danger">{{ $errors->first('title') }}</span>
                                            @endif
                                        </div>
                                <div class="col-md-12">
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Title <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" placeholder="Title" id="title"
                                                name="title" value="{{ old('title') }}">
                                            <input type="hidden" class="form-control" name="slug" id="slug">
                                            

                                            @if ($errors->has('title'))
                                            <span class="text-danger">{{ $errors->first('title') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    

                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Title Description <span class="text-danger"> *</span></label>
                                            <textarea class="form-control" name="description" id="editor"
                                                placeholder="Enter Description"></textarea>

                                            @if ($errors->has('description'))
                                            <span class="text-danger">{{ $errors->first('description') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Brands-Logo <span class="text-danger"> *</span></label>
                                            <input type="file" class="form-control" id="logo_img_src" name="logo_img_src"
                                                accept="image/*">

                                            @if ($errors->has('logo_img_src'))
                                            <span class="text-danger">{{ $errors->first('logo_img_src') }}</span>
                                            @endif

                                            <div class="image-preview" id="logo_img_preview">
                                                <img src="{{ asset('public/assets/images/placeholder-image.webp') }}"
                                                    alt="Image">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Short Description <span class="text-danger"> *</span></label>
                                            <textarea class="form-control" name="short_desc" id="editor"
                                                placeholder="Enter Description"></textarea>

                                            @if ($errors->has('description'))
                                            <span class="text-danger">{{ $errors->first('description') }}</span>
                                            @endif
                                        </div>
                                    </div>
                            </div>
<div class="form-group row">
    <div class="col-md-12">
        <label>
            <input type="checkbox" name="other_product" value="1">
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