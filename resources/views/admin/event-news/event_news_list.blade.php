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
                            <h4 class="box-title">List Events</h4>
                            <a class="btn btn-sm btn-info" href="{{ route('event_news_add') }}">Add
                            </a>
                        </div>
                        
                        <table id="example" class="table table-striped table-bordered display" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Home-Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($event_list as $list)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $list->title }}</td>
                                    <td>
                                        <a href="{{ route('event_news_action', ['id' => $list->id] ) }}"
                                            class="btn btn-sm btn-{{ $list->status ? 'success' : 'danger' }}"
                                            onclick="event.preventDefault(); document.getElementById('update-status-form-{{ $list->id }}').submit();"
                                            title="{{ $list->status ? 'Active' : 'Inactive' }}">
                                            <i class="fa {{ $list->status ? 'fa-thumbs-up' : 'fa-thumbs-down' }} fa-2x"
                                                aria-hidden="true"></i>
                                        </a>

                                        <form id="update-status-form-{{ $list->id }}"
                                            action="{{ route('event_news_action', ['id' => $list->id] ) }}"
                                            method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{route('event_priority_update')}}" method="post">
                                            <input type="hidden" name="event_id" value="{{$list->id}}">
                                           <input type="text" name="priority" value="{{ $list->priority }}"> 
                                           {{csrf_field()}}
                                           <input type="submit" name="submit" value="Update">
                                        </form>
                                        
                                    </td>
                                    <!-- home-status -->
                                    <td>
                                        <a href="{{ route('event_news_home_action', ['id' => $list->id]) }}"
                                            class="btn btn-sm btn-{{ $list->home_status ? 'success' : 'danger' }}"
                                            onclick="event.preventDefault(); document.getElementById('update-home-status-form-{{ $list->id }}').submit();"
                                            title="{{ $list->home_status ? 'Active' : 'Inactive' }}">
                                            <i class="fa {{ $list->home_status ? 'fa-thumbs-up' : 'fa-thumbs-down' }} fa-2x"
                                                aria-hidden="true"></i>
                                        </a>

                                        <form id="update-home-status-form-{{ $list->id }}"
                                            action="{{ route('event_news_home_action', ['id' => $list->id]) }}"
                                            method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </td>

                                    <td>
                                        <a href="{{ route('event_news_edit', ['id' => $list->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit Products-Application"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('event_news_destory', ['id' => $list->id] ) }}"><i
                                                class="fa fa-trash fa-2x" style="color:red"
                                                title="Delete Products-Application"></i></a>
                                        <a href="{{ route('event_news_images_show', ['id' => $list->id]) }}">
                                            <i class="fa fa-list fa-2x" style="color:#e7f513;" title="Images"></i>
                                        </a>
                                        @csrf
                                        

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