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
                            <h4 class="box-title">List Application</h4>
                            <a class="btn btn-sm btn-info" href="{{ route('product_application_add') }}">Add
                            </a>
                        </div>

                        <table id="example" class="table table-striped table-bordered display" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Application</th>
                                    <th>Status</th>
                                    <th>Home-Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product_application_list as $list)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $list->title }}</td>
                                    <td>
                                        <a href="{{ route('product_application_action', ['id' => $list->id]) }}"
                                            class="btn btn-sm btn-{{ $list->status ? 'success' : 'danger' }}"
                                            onclick="event.preventDefault(); document.getElementById('update-status-form-{{ $list->id }}').submit();"
                                            title="{{ $list->status ? 'Active' : 'Inactive' }}">
                                            <i class="fa {{ $list->status ? 'fa-thumbs-up' : 'fa-thumbs-down' }} fa-2x"
                                                aria-hidden="true"></i>
                                        </a>

                                        <form id="update-status-form-{{ $list->id }}"
                                            action="{{ route('product_application_action', ['id' => $list->id]) }}"
                                            method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </td>

                                    <!-- Home Status Toggle -->
                                    <td>
                                        <a href="{{ route('product_application_home_action', ['id' => $list->id]) }}"
                                            class="btn btn-sm btn-{{ $list->home_status ? 'success' : 'danger' }}"
                                            onclick="event.preventDefault(); document.getElementById('update-home-status-form-{{ $list->id }}').submit();"
                                            title="{{ $list->home_status ? 'Active' : 'Inactive' }}">
                                            <i class="fa {{ $list->home_status ? 'fa-thumbs-up' : 'fa-thumbs-down' }} fa-2x"
                                                aria-hidden="true"></i>
                                        </a>

                                        <form id="update-home-status-form-{{ $list->id }}"
                                            action="{{ route('product_application_home_action', ['id' => $list->id]) }}"
                                            method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </td>

                                    <td>
                                        <a href="{{ route('product_application_edit', ['id' => $list->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit Products-Application"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('product_application_destory', ['id' => $list->id] ) }}"><i
                                                class="fa fa-trash fa-2x" style="color:red"
                                                title="Delete Products-Application"></i></a>
                                        @csrf
                                        <a href="{{ route('product_sub_application_add', ['id' => $list->id]) }}">
                                            <i class="fa fa-list fa-2x" style="color:blue"
                                                title="Add-Sub-Application"></i>
                                        </a>
                                        <a href="{{ route('product_application_category_add', ['id' => $list->id]) }}">
                                            <i class="fa fa-list fa-2x" style="color:green"
                                                title="Add-Application-category"></i>
                                        </a>
                                        <a href="{{ route('list_application_add', ['id' => $list->id]) }}">
                                            <i class="fa fa-list fa-2x" style="color:black"
                                                title="Add-Multiple-application"></i>
                                        </a>
                                        <a href="{{ route('brand_application_add', ['id' => $list->id]) }}">
                                            <i class="fa fa-list fa-2x" style="color:Tomato"
                                                title="Add-Brands-application"></i>
                                        </a>
                                        @if($list->id == 12)
                                        <a href="{{ route('product_application_furnace_Show', ['id' => $list->id]) }}">
                                            <i class="fa fa-list fa-2x" style="color:black"
                                                title="Add-Multiple-application"></i>
                                        </a>
                                        @endif

                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection