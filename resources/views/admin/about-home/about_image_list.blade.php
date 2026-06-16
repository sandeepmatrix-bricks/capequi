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
                            
                        </div>
                        
                        <table id="example" class="table table-striped table-bordered display" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($about_image_list as $list)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>
                                    <img src="{{asset('public/about/image/image/'.$list->img_src)}}"
                                    alt="Image" style="height:50px; width:50px;">
                                    </td>
                                   
                                    <td>
                                        <a href="{{ route('about_image_edit', ['id' => $list->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit "></i></a>
                                        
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