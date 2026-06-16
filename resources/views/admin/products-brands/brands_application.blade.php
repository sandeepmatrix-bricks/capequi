@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Application-Brands - ({{ $show_pannel->title }})</h4>
                            <a href="{{ route('product_brands_Show') }}">
                            <button class="btn btn-sm btn-info"
                                                style="margin-top: -6%;margin-left: 437px;">Back </button></a>
                        </div>
                        <form method="post"
                            action="{{ route('brands_application_store', ['id' => $product_brands_id]) }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="product_brands_id" value={{$product_brands_id}}>
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Application-Brands</label>
                                                <select class="form-control" name="brands_application_id">
                                                    <option value="" disabled selected>Select Your Application</option>
                                                    @foreach($list_application as $app)
                                                    <option value="{{ $app->id }}"
                                                        {{ old('brands_application_id') == $app->id ? 'selected' : '' }}>
                                                        {{ $app->title }}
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
                                                style="margin-top:19%;">Add </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <table id="example" class="table table-striped table-bordered display" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Application-Brands</th>
                                    <th>Action</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(COUNT($list_brands) > 0)
                                @foreach($list_brands as $app_brands)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $app_brands->title }}</td>
                                    <td>
                                        <a href="{{ route('brands_application_edit', ['id' => $app_brands->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit-Application-Category"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('brands_application_destory',['id' => $app_brands->id]) }}"><i
                                                class="fa fa-trash fa-2x" style="color:red"></i></a>
                                        @csrf
                                    </td>
                                    <td>
                                        <a href="{{ route('brands_application_action', ['id' => $app_brands->id] ) }}"
                                            class="btn btn-sm btn-{{ $app_brands->status ? 'success' : 'danger' }}"
                                            onclick="event.preventDefault(); document.getElementById('update-status-form-{{ $app_brands->id }}').submit();"
                                            title="{{ $app_brands->status ? 'Active' : 'Inactive' }}">
                                            <i class="fa {{ $app_brands->status ? 'fa-thumbs-up' : 'fa-thumbs-down' }} fa-2x"
                                                aria-hidden="true"></i>
                                        </a>

                                        <form id="update-status-form-{{ $app_brands->id }}"
                                            action="{{ route('brands_application_action', ['id' => $app_brands->id] ) }}"
                                            method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="3" class="text-danger text-center">No Data Found!</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection