@extends('auth.dashboard')

@section('content')


<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">
                        <div class="text-left">
                            <h4>Edit-Products</h4>
                        </div>
                        <form method="post" action="{{ route('product_update',$data_edit->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <input type="hidden" name="product_category_id" value={{$product_category_id}}>
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>Product-Name</label>
                                            <div class="mb-3 mt-3 w-100">
                                                <input type="text" class="form-control" placeholder="Product-Name"
                                                    name="title" value="{{ $data_edit->title }}">
                                                <span class="text-danger">
                                                    @error('title')
                                                    {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                                <label>URL to Link <span class="text-danger">*</span></label>
                                                <input type="text" name="description" class="form-control" value="{{$data_edit->description}}">
                                                
                                        </div>
                                        
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check mb-7" style="padding: 10px; margin-left: 5px;">
                                                    <button class="btn btn-sm btn-info" type="submit">Update</button>
                                                </div>
                                            </div>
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

@endsection