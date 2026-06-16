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
                            <h4 class="box-title">List Category</h4>
                            <a class="btn btn-sm btn-info" href="{{ route('product_category_add') }}">Add
                            </a>
                        </div>
                        
                        <table id="example" class="table table-striped table-bordered display" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Category</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product_category_list as $list)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $list->title }}</td>
                                    <td>
                                        <form action="{{route('product_category_priority_update')}}" method="post">
                                            <input type="hidden" name="category_id" value="{{$list->id}}">
                                           <input type="text" name="priority" value="{{ $list->priority }}"> 
                                           {{csrf_field()}}
                                           <input type="submit" name="submit" value="Update">
                                        </form>
                                        
                                        </td>
                                    <td>
                                        <a href="{{ route('product_category_action', ['id' => $list->id] ) }}"
                                            class="btn btn-sm btn-{{ $list->status ? 'success' : 'danger' }}"
                                            onclick="event.preventDefault(); document.getElementById('update-status-form-{{ $list->id }}').submit();"
                                            title="{{ $list->status ? 'Active' : 'Inactive' }}">
                                            <i class="fa {{ $list->status ? 'fa-thumbs-up' : 'fa-thumbs-down' }} fa-2x"
                                                aria-hidden="true"></i>
                                        </a>

                                        <form id="update-status-form-{{ $list->id }}"
                                            action="{{ route('product_category_action', ['id' => $list->id] ) }}"
                                            method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </td>
                                    <td>
                                        <a href="{{ route('product_category_edit', ['id' => $list->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit Products-Category"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('product_category_destory', ['id' => $list->id] ) }}"><i
                                                class="fa fa-trash fa-2x" style="color:red"
                                                title="Delete Products-Category"></i></a>
                                        @csrf
                                        <a href="{{ route('product_list', ['id' => $list->id]) }}">
                                            <i class="fa fa-list fa-2x" style="color:blue" title="Add-Products"></i>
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