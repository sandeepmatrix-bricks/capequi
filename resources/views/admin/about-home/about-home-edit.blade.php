@extends('auth.dashboard')

@section('content')


<div class="content">
    <div class="row">
        <div class="col-lg-30">
            <div class="card" style="padding: 39px; margin-top: -36px; margin-right: 13px; margin-left: -12px;">
                <form method="post" action="{{ route('about_home_update',$data_edit->id) }}" enctype="multipart/form-data">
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
                                        <label>Sub-Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="sub_title" 
                                                placeholder="Sub-Title" value="{{$data_edit->sub_title}}">
                                                

                                            @if ($errors->has('sub_title'))
                                            <span class="text-danger">{{ $errors->first('sub_title') }}</span>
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
                                                <img src="{{asset('public/about/home/image/'.$data_edit->img_src)}}"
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