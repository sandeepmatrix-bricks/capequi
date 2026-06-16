@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">
                    
                        <div class="text-left">
                            <h4>Sub-Application - ({{ $show_pannel->title }})</h4>
                        </div>
                        <form method="post" action="{{ route('product_sub_application_store', ['id' => $product_application_id]) }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="product_application_id" value={{$product_application_id}}>
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Title</label>
                                                <input type="text" class="form-control" placeholder="Title" name="title" required>
                                                <span class="text-danger">
                                                    @error('title')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-md btn-info" type="submit" style="margin-top:19%;">Add </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <table id="example" class="table table-striped table-bordered display" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Title</th>
                                    <th>Action</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            @if(COUNT($list_product_sub_appli) > 0)
                                @foreach($list_product_sub_appli as  $sub_app)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $sub_app->title }}</td>
                                        <td>
                                        <a href="{{ route('product_sub_application_edit', ['id' => $sub_app->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit Products-Application"></i></a>
                                        <a onclick="return confirm('Are you sure?')" href="{{ route('product_sub_application_destory',['id' => $sub_app->id]) }}"><i class="fa fa-trash fa-2x" style="color:red"></i></a>
                                                    @csrf
                                        </td>
                                        <td>
                                        <a href="{{ route('product_sub_application_action', ['id' => $sub_app->id] ) }}"
                                            class="btn btn-sm btn-{{ $sub_app->status ? 'success' : 'danger' }}"
                                            onclick="event.preventDefault(); document.getElementById('update-status-form-{{ $sub_app->id }}').submit();"
                                            title="{{ $sub_app->status ? 'Active' : 'Inactive' }}">
                                            <i class="fa {{ $sub_app->status ? 'fa-thumbs-up' : 'fa-thumbs-down' }} fa-2x"
                                                aria-hidden="true"></i>
                                        </a>

                                        <form id="update-status-form-{{ $sub_app->id }}"
                                            action="{{ route('product_sub_application_action', ['id' => $sub_app->id] ) }}"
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