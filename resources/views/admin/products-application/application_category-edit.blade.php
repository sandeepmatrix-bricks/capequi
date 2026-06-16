@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">
                        <h4 class="box-title">Edit Application Category</h4>
                        <form method="post"
                            action="{{ route('product_application_category_update',$app_cat_edit->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Application-Category</label>
                                                <select class="form-control" name="category_id">
                                                    <option value="" disabled selected>Select Your Category</option>
                                                    @foreach($app_cat as $cat)
                                                    <option value="{{ $cat->id }}"
                                                        {{ old('category_id', isset($app_cat_edit) ? $app_cat_edit->category_id : '') == $cat->id ? 'selected' : '' }}>
                                                        {{ $cat->title }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                                @error('category_id')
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