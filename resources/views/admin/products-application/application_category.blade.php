@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Application-Category - ({{ $show_list->title }})</h4>
                        </div>
                        <form method="post"
                            action="{{ route('product_application_category_store', ['id' => $product_application_id]) }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="product_application_id" value={{$product_application_id}}>
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Application-Category</label>
                                                <select class="form-control" name="category_id">
                                                    <option value="" disabled selected>Select Your Category</option>
                                                    @foreach($list_category as $cat)
                                                    <option value="{{ $cat->id }}"
                                                        {{ old('category_id') == $cat->id ? 'selected' : '' }}>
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
                                    <th>Application-Category</th>
                                    <th>Action</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(COUNT($list_appli_category) > 0)
                                @foreach($list_appli_category as $app_cat)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $app_cat->title }}</td>
                                    <td>
                                        <a
                                            href="{{ route('product_application_category_edit', ['id' => $app_cat->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit-Application-Category"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('product_application_category_destory',['id' => $app_cat->id]) }}"><i
                                                class="fa fa-trash fa-2x" style="color:red"></i></a>
                                        @csrf
                                    </td>
                                    <td>
                                        <a href="{{ route('product_application_category_action', ['id' => $app_cat->id] ) }}"
                                            class="btn btn-sm btn-{{ $app_cat->status ? 'success' : 'danger' }}"
                                            onclick="event.preventDefault(); document.getElementById('update-status-form-{{ $app_cat->id }}').submit();"
                                            title="{{ $app_cat->status ? 'Active' : 'Inactive' }}">
                                            <i class="fa {{ $app_cat->status ? 'fa-thumbs-up' : 'fa-thumbs-down' }} fa-2x"
                                                aria-hidden="true"></i>
                                        </a>

                                        <form id="update-status-form-{{ $app_cat->id }}"
                                            action="{{ route('product_application_category_action', ['id' => $app_cat->id] ) }}"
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