@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Brands-Category- ({{ $show_pannel->title }})</h4>
                        </div>
                        <form method="post"
                            action="{{ route('brands_category_store', ['id' => $product_brands_id]) }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="product_brands_id" value={{$product_brands_id}}>
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Brands-Category</label>
                                                <select class="form-control" name="brands_category_id">
                                                    <option value="" disabled selected>Select Your Category</option>
                                                    @foreach($list_category as $app)
                                                    <option value="{{ $app->id }}"
                                                        {{ old('brands_category_id') == $app->id ? 'selected' : '' }}>
                                                        {{ $app->title }}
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
                                    <th>Brands-Category</th>
                                    <th>Action</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(COUNT($fetch_category) > 0)
                                @foreach($fetch_category as $cat_brands)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $cat_brands->title }}</td>
                                    <td>
                                        <a href="{{ route('brands_category_edit', ['id' => $cat_brands->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit-Application-Category"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('brands_category_destory',['id' => $cat_brands->id]) }}"><i
                                                class="fa fa-trash fa-2x" style="color:red"></i></a>
                                        @csrf
                                    </td>
                                    <td>
                                        <a href="{{ route('brands_category_action', ['id' => $cat_brands->id] ) }}"
                                            class="btn btn-sm btn-{{ $cat_brands->status ? 'success' : 'danger' }}"
                                            onclick="event.preventDefault(); document.getElementById('update-status-form-{{ $cat_brands->id }}').submit();"
                                            title="{{ $cat_brands->status ? 'Active' : 'Inactive' }}">
                                            <i class="fa {{ $cat_brands->status ? 'fa-thumbs-up' : 'fa-thumbs-down' }} fa-2x"
                                                aria-hidden="true"></i>
                                        </a>

                                        <form id="update-status-form-{{ $cat_brands->id }}"
                                            action="{{ route('brands_category_action', ['id' => $cat_brands->id] ) }}"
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