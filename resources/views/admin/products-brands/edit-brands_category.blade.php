@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">
                        <h4 class="box-title">Edit Brands Category</h4>
                        <form method="post" action="{{ route('brands_category_update',$brands_cate_edit->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Brands-Category</label>
                                                <select class="form-control" name="brands_category_id">
                                                    <option value="" disabled selected>Select Your Category</option>
                                                    @foreach($list_category as $brands)
                                                    <option value="{{ $brands->id }}"
                                                        {{ old('brands_category_id', isset($brands_cate_edit) ? $brands_cate_edit->brands_category_id : '') == $brands->id ? 'selected' : '' }}>
                                                        {{ $brands->title }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                                @error('brands_category_id')
                                                {{ $message }}
                                                @enderror
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-md btn-info" type="submit"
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