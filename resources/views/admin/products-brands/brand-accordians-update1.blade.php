@extends('auth.dashboard')

@section('content')


<div class="content">
    <div class="row">
        <div class="col-lg-30">
            <div class="card" style="padding: 39px; margin-top: -36px; margin-right: 13px; margin-left: -12px;">
                @if(isset($fetch_acc_details))
                <form method="post" action="{{ route('brands_accordians_update1') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="brand_id" value="{{$fetch_accordian_layout->brand_id}}">
                    <input type="hidden" name="accordian_id" value="{{$fetch_accordian_layout->id}}">
                    
                    <div class="card-body">
                        <div class="box-content">
                            <div class="row">
                                <div class="col-md-8">
                                    
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Accordian Name</label>
                                            <input type="text" name="accordian_title" class="form-control" value="{{$fetch_accordian_layout->accordian_name}}">
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Section1 Description (left) <span class="text-danger"> *</span></label>
                                            <textarea class="form-control" name="sec1_desc" id="editor"
                                                placeholder="Enter Description">{!! $fetch_acc_details->sec1_desc  !!}</textarea>

                                            @if ($errors->has('description'))
                                            <span class="text-danger">{{ $errors->first('description') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Section2 Image (right)<span class="text-danger"> *</span></label>
                                            <input type="file" class="form-control" id="sec2_image" name="sec2_image"
                                                accept="image/*">

                                            <input type="hidden" name="old_sec2_image" value="{{$fetch_acc_details->sec2_image}}">

                                            <div class="image-preview" id="logo_img_preview">
                                                <img src="{{ asset('public/product_brands/image/accordians') }}/{{$fetch_acc_details->sec2_image}}"
                                                    alt="Image">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Full Content Description <span class="text-danger"> *</span></label>
                                            <textarea class="form-control" name="full_content_desc" id="editor2"
                                                placeholder="Enter Description">{!! $fetch_acc_details->full_content_desc  !!}</textarea>

                                            @if ($errors->has('description'))
                                            <span class="text-danger">{{ $errors->first('description') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Data Sheet</label>
                                            <input type="file" class="form-control" id="broucher_upload" name="broucher_upload"
                                                accept=""><br>
                                            @if($fetch_acc_details->broucher_upload != '' || $fetch_acc_details->broucher_upload != NULL)
                                            <span class="text-danger">{{$fetch_acc_details->broucher_upload}}</span>&nbsp;<a href="{{route('product_brands_accordian_brochure_remove')}}/{{$fetch_acc_details->id}}" class="btn btn-xs btn-danger">X</a>
                                            @endif
                                            <input type="hidden" class="form-control" id="old_broucher_upload" name="old_broucher_upload"
                                                accept="" value="{{$fetch_acc_details->broucher_upload}}">

                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Spec Sheet</label>
                                            <input type="file" class="form-control" id="spec_upload" name="spec_upload"
                                                accept=""><br>
                                                @if($fetch_acc_details->spec_upload != '' || $fetch_acc_details->spec_upload != NULL)
                                                <span class="text-danger">{{$fetch_acc_details->spec_upload}}</span>&nbsp;<a href="{{route('product_brands_accordian_specsheet_remove')}}/{{$fetch_acc_details->id}}" class="btn btn-xs btn-danger">X</a>
                                                @endif
                                            <input type="hidden" class="form-control" id="old_spec_upload" name="old_spec_upload"
                                                accept="" value="{{$fetch_acc_details->spec_upload}}">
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
                @else
                <form method="post" action="{{ route('brands_accordians_update1') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="brand_id" value="{{$fetch_accordian_layout->brand_id}}">
                    <input type="hidden" name="accordian_id" value="{{$fetch_accordian_layout->id}}">
                    <div class="card-body">
                        <div class="box-content">
                            <div class="row">
                                <div class="col-md-8">
                                    
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Section1 Description (left) <span class="text-danger"> *</span></label>
                                            <textarea class="form-control" name="sec1_desc" id="editor"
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
                                            <label>Section2 Image (right)<span class="text-danger"> *</span></label>
                                            <input type="file" class="form-control" id="sec2_image" name="sec2_image"
                                                accept="image/*">

                                            

                                            <div class="image-preview" id="logo_img_preview">
                                                <img src="{{ asset('public/assets/images/placeholder-image.webp') }}"
                                                    alt="Image">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Full Content Description <span class="text-danger"> *</span></label>
                                            <textarea class="form-control" name="full_content_desc" id="editor2"
                                                placeholder="Enter Description"></textarea>

                                            @if ($errors->has('description'))
                                            <span class="text-danger">{{ $errors->first('description') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Data Sheet</label>
                                            <input type="file" class="form-control" id="broucher_upload" name="broucher_upload"
                                                accept="">
                                            

                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Spec Sheet</label>
                                            <input type="file" class="form-control" id="spec_upload" name="spec_upload"
                                                accept="">
                                            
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
                @endif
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