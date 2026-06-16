@extends('auth.dashboard')

@section('content')


<div class="content">
    <div class="row">
        <div class="col-lg-30">
            <div class="card" style="padding: 39px; margin-top: -36px; margin-right: 13px; margin-left: -12px;">
                @if(isset($fetch_acc_details))
                
                <form method="post" action="{{ route('brands_accordians_update5') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="brand_id" value="{{$fetch_accordian_layout->brand_id}}">
                    <input type="hidden" name="accordian_id" value="{{$fetch_accordian_layout->id}}">
                    <div class="card-body">
                        <div class="box-content">
                            
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Image Upload<span class="text-danger"> *</span></label>
                                            <input type="file" class="form-control" id="sec2_image" name="sec2_image"
                                                accept="image/*">

                                            <input type="hidden" name="old_sec2_image" value="">

                                            
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-7">
                                    
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Description<span class="text-danger"> *</span></label>
                                            <textarea class="form-control" name="sec1_desc" id="editor"
                                                placeholder="Enter Description"></textarea>

                                           
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>Data Sheet</label>
                                            <input type="file" class="form-control" id="broucher_upload" name="broucher_upload"
                                                accept="">
                                            @if($fetch_accordian_layout->broucher_upload != '' || $fetch_accordian_layout->broucher_upload != NULL)
                                            <span class="text-danger">{{$fetch_accordian_layout->broucher_upload}}</span>&nbsp;<a href="{{route('product_brands_accordian_brochure_remove')}}/{{$fetch_accordian_layout->id}}" class="btn btn-xs btn-danger">X</a>
                                            @endif
                                            <input type="hidden" class="form-control" id="old_broucher_upload" name="old_broucher_upload"
                                                accept="" value="{{$fetch_accordian_layout->broucher_upload}}">
                                    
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
                @else
                
                @endif
            </div>
        </div>
    </div>

</div>

@php 
    $get_accordian_details = DB::table('accordian_details')
                            ->where('brand_id','=',$fetch_accordian_layout->brand_id)
                            ->where('accordian_id','=',$fetch_accordian_layout->id)
                            ->where('layout','=',5)
                            ->get();
@endphp
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        
                        
                        <table id="example" class="table table-striped table-bordered display" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Image</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=1; ?>
                                @if($get_accordian_details->count() >=1)
                                @foreach($get_accordian_details as $accordian_details)
                                <tr>
                                    <td>{{$i++}}</td>
                                    <td>{{$accordian_details->sec2_image}}</td>
                                    <td>
                                       
                                        {!! $accordian_details->sec1_desc !!}   
                                    </td>
                                    <td>
                                        <a href="{{route('brands_accordians_update_edit_show')}}/{{$accordian_details->id}}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit-Application-Category"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href=""><i
                                                class="fa fa-trash fa-2x" style="color:red"></i></a>
                                        @csrf
                                    </td>
                                    
                                </tr>
                                @endforeach
                                @endif
                                
                            </tbody>
                        </table>
                    </div>
                </div>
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