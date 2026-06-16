@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">
                        <h4 class="box-title">Update Brand Property</h4>
                        <form method="post" action="{{ route('brands_property_update') }}"
                            enctype="multipart/form-data">
                            @csrf
                           
                            <input type="hidden" name="property_id" value="{{$fetch_property_name->id}}">
                            <input type="hidden" name="brand_id" value="{{$fetch_property_name->brand_id}}">
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Application-Brands</label>
                                                <input type="text" class="form-control" name="property_name" value="{{$fetch_property_name->property_name}}">
                                               
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-md btn-info" type="submit" name="submit"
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