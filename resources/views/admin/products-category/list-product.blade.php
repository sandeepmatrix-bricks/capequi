@extends('auth.dashboard')

@section('content')
<style>
    #example_wrapper {
        overflow-x: scroll !important;
    }

    .btn.btn-sm {
        font-size: 12px;
        line-height: 13px;
        padding: 5px 9px;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-30">
            <div class="card">
                <div class="card-body">
                    <!-- Your table and scripts go here -->
                    <div class="box-content">
                        <div class="box-title-container"
                            style="margin-bottom: 15px;align-items: center;justify-content: space-between;display: flex;">
                            <h4 class="box-title">List Products - ({{ $fetch_category_details->title }})</h4>
                            <a class="btn btn-sm btn-info"
                                href="{{ route('product_add', ['id' => $product_category_id]) }}">Add Product

                            </a>
                        </div>

                        <table id="example" class="table table-striped table-bordered display" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Product Name</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(COUNT($list_product) > 0)
                                @foreach($list_product as $key)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $key->title }}</td>
                                    <td>
                                        <a href="{{ route('product_action', ['id' => $key->id] ) }}"
                                            class="btn btn-sm btn-{{ $key->status ? 'success' : 'danger' }}"
                                            onclick="event.preventDefault(); document.getElementById('update-status-form-{{ $key->id }}').submit();"
                                            title="{{ $key->status ? 'Active' : 'Inactive' }}">
                                            <i class="fa {{ $key->status ? 'fa-thumbs-up' : 'fa-thumbs-down' }} fa-2x"
                                                aria-hidden="true"></i>
                                        </a>

                                        <form id="update-status-form-{{ $key->id }}"
                                            action="{{ route('product_action', ['id' => $key->id] ) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                        </form>
                                    </td>
                                    <td>
                                        <a href="{{ route('product_edit', ['id' => $key->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('product_destory',['id' => $key->id]) }}"><i
                                                class="fa fa-trash fa-2x" style="color:red"></i></a>
                                        @csrf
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
</div>








@endsection