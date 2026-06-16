@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">
                        <h4 class="box-title">Edit Application Brands</h4>
                        <form method="post"
                            action="{{ route('brand_application_update',$app_brands_edit->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Application-Brands</label>
                                                <select class="form-control" name="brand_id">
                                                    <option value="" disabled selected>Select Your Brands</option>
                                                    @foreach($app_brands as $cat)
                                                    <option value="{{ $cat->id }}"
                                                        {{ old('brand_id', isset($app_brands_edit) ? $app_brands_edit->brand_id : '') == $cat->id ? 'selected' : '' }}>
                                                        {{ $cat->title }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                                @error('brand_id')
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