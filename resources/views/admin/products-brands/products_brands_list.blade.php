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
                    <div class="box-content" >
                        <div class="box-title-container" style="margin-bottom: 15px;align-items: center;justify-content: space-between;display: flex;">
                            <h4 class="box-title">List Brands</h4>
                            <a class="btn btn-sm btn-info" href="{{ route('product_brands_add') }}">Add
                            </a>
                        </div>
                        
                        <table id="example" class="table table-striped table-bordered display" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Brands</th>
                                    <th>Status</th>
                                    <th>Solution</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product_brands_list as $list)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $list->title }}</td>
                                    <td>
                                        <a href="{{ route('product_brands_action', ['id' => $list->id] ) }}"
                                            class="btn btn-sm btn-{{ $list->status ? 'success' : 'danger' }}"
                                            onclick="event.preventDefault(); document.getElementById('update-status-form-{{ $list->id }}').submit();"
                                            title="{{ $list->status ? 'Active' : 'Inactive' }}">
                                            <i class="fa {{ $list->status ? 'fa-thumbs-up' : 'fa-thumbs-down' }} fa-2x"
                                                aria-hidden="true"></i>
                                        </a>

                                        <form id="update-status-form-{{ $list->id }}"
                                            action="{{ route('product_brands_action', ['id' => $list->id] ) }}"
                                            method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </td>
                                    <td>
                                        @if($list->solution_status == 1)
                                            <a href="{{route('product_brands_solution_action_disable')}}/{{$list->id}}" class="btn btn-sm btn-success"><i class="fa fa-thumbs-up fa-2x" aria-hidden="true"></i></a>
                                        @else
                                            <a href="{{route('product_brands_solution_action_enable')}}/{{$list->id}}" class="btn btn-sm btn-danger"><i class="fa fa-thumbs-down fa-2x" aria-hidden="true"></i></a>
                                        @endif
                                        
                                        
                                        
                                    </td>
                                    <td>
                                        <a href="{{ route('product_brands_edit', ['id' => $list->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit Products-Brands"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('product_brands_destory', ['id' => $list->id] ) }}"><i
                                                class="fa fa-trash fa-2x" style="color:red"
                                                title="Delete Products-Brands"></i></a>
                                        @csrf
                                        <a href="{{ route('brands_application_add', ['id' => $list->id]) }}">
                                            <i class="fa fa-list fa-2x" style="color:blue" title="Add-Application"></i>
                                        </a>
                                        <a href="{{ route('brands_category_add', ['id' => $list->id]) }}">
                                            <i class="fa fa-list fa-2x" style="color:black" title="Add-Category"></i>
                                        </a>
                                        <a href="{{ route('brands_properties_add', ['id' => $list->id]) }}">
                                            <i class="fa fa-list fa-2x" style="color:#d57c21;" title="Add-properties"></i>
                                        </a>
                                        <a href="{{ route('brands_advantages_add', ['id' => $list->id]) }}">
                                            <i class="fa fa-list fa-2x" style="color:green" title="Add-Advantages"></i>
                                        </a>
                                        <a href="{{ route('brands_accordians_add', ['id' => $list->id]) }}">
                                            <i class="fa fa-list fa-2x" style="color:#e7f513;" title="Accordians"></i>
                                        </a>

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