@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Solution</h4>
                            <a href="{{ route('product_brands_Show') }}">
                            <button class="btn btn-sm btn-info"
                                                style="margin-top: -6%;margin-left: 437px;">Back </button></a>
                        </div>
                        <form method="post"
                            action="{{ route('admin.solutions_admin_show_update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3 mt-3 w-100">
                                                <label> Title</label>
                                                <input type="text" class="form-control" name="solution_title" value="{{$solution_details->solution_title}}">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Short Description</label>
                                                <textarea class="form-control" name="short_description">{!! $solution_details->short_desc !!}</textarea>
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Description</label>
                                                <textarea class="form-control" name="description" id="editor">{!! $solution_details->description !!}</textarea>
                                                
                                                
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