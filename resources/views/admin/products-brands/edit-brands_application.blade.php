@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">
                        <h4 class="box-title">Edit Application Brands</h4>
                        <form method="post" action="{{ route('brands_application_update',$brands_appli_edit->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Application-Brands</label>
                                                <select class="form-control" name="brands_application_id">
                                                    <option value="" disabled selected>Select Your Application</option>
                                                    @foreach($list_application as $brands)
                                                    <option value="{{ $brands->id }}"
                                                        {{ old('brands_application_id', isset($brands_appli_edit) ? $brands_appli_edit->brands_application_id : '') == $brands->id ? 'selected' : '' }}>
                                                        {{ $brands->title }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                                @error('brands_application_id')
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