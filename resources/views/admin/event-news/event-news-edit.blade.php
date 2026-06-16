@extends('auth.dashboard')

@section('content')


<div class="content">
    <div class="row">
        <div class="col-lg-30">
            <div class="card" style="padding: 39px; margin-top: -36px; margin-right: 13px; margin-left: -12px;">
                <form method="post" action="{{ route('event_news_update',$data_edit->id) }}" enctype="multipart/form-data">
                @csrf
                @method('put')
                    <div class="card-body">
                        <div class="box-content">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Title <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" name="title" id="title"
                                                placeholder="Enter Title" value="{{$data_edit->title}}">

                                            @if ($errors->has('title'))
                                            <span class="text-danger">{{ $errors->first('title') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                        <label>Location <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="location" id="location"
                                                placeholder="Location" value="{{$data_edit->location}}">
                                                <input type="hidden" class="form-control" name="slug" id="slug"
                                                value="{{$data_edit->slug}}">
                                            <input type="hidden" class="form-control" name="old_slug"
                                                value="{{$data_edit->slug}}">

                                            @if ($errors->has('short_description'))
                                            <span class="text-danger">{{ $errors->first('short_description') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                        <label>Event Date <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="event_date" id="event_date"
                                                placeholder="Event Date" value="{{$data_edit->event_date}}">
                                                

                                            @if ($errors->has('short_description'))
                                            <span class="text-danger">{{ $errors->first('short_description') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Description <span class="text-danger"> *</span></label>
                                            <textarea class="form-control editor" name="description"
                                                placeholder="Enter Description">{{$data_edit->description}}</textarea>

                                            @if ($errors->has('description'))
                                            <span class="text-danger">{{ $errors->first('description') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Main Description <span class="text-danger"></span></label>
                                            <textarea class="form-control editor1" id="editor1" name="main_description"
                                                placeholder="Enter Description">{{$data_edit->main_description}}</textarea>

                                           
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Image <span class="text-danger"> *</span></label>
                                            <input type="file" class="form-control" id="img_src" name="img_src"
                                                accept="image/*">
                                            <input type="hidden" name="old_img_src" value="{{$data_edit->img_src}}">

                                            @if ($errors->has('img_src'))
                                            <span class="text-danger">{{ $errors->first('img_src') }}</span>
                                            @endif

                                            <div class="image-preview" id="img_preview">
                                                <img src="{{asset('public/event/image/'.$data_edit->img_src)}}"
                                                    alt="Image">

                                            </div>
                                        </div>
                                    </div>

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
        const locationInput = document.getElementById("location");
        const slugInput = document.getElementById("slug");

        locationInput.addEventListener("input", function () {
            const inputValue = locationInput.value; // Use inputValue for readability
            const slugValue = inputValue
                .toLowerCase()
                .trim() // Ensure leading/trailing spaces are removed
                .replace(/\s+/g, "-") // Replace multiple spaces with a single hyphen
                .replace(/[^\w-]/g, ""); // Remove all non-alphanumeric and non-hyphen characters

            slugInput.value = slugValue;
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const img_src = document.getElementById('img_src');
        const img_preview = document.getElementById('img_preview');

        img_src.addEventListener('change', function () {
            preview_image(img_src, img_preview);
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