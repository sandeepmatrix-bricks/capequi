@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Our Team</h4>
                            
                            
                        </div>
                        <form method="post"
                            action="{{ route('admin.about_us_our_team_insert') }}"
                            enctype="multipart/form-data">
                            @csrf
                            
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label> Full Name</label>
                                                <input type="text" class="form-control" name="full_name" >
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label> Image Upload</label>
                                                <input type="file" class="form-control" name="image_upload">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Designation</label>
                                                
                                                <input type="text" class="form-control" name="designation">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-md btn-info" type="submit" name="submit"
                                                style="margin-top:19%;">Add New </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        
                    </div>
                    <div class="box-content" >
                        <div class="box-title-container" style="margin-bottom: 15px;align-items: center;justify-content: space-between;display: flex;">
                            
                        </div>
                        
                        <table id="example" class="table table-striped table-bordered display" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 1; @endphp
                                @foreach($fetch_our_team as $our_team)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $our_team->image_upload }}</td>
                                    <td>
                                        {{ $our_team->full_name }}
                                    </td>
                                    <td>
                                       
                                       {{ $our_team->designation }} 
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.about_us_our_team_update', ['id' => $our_team->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit Products-Brands"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('admin.about_us_our_team_destory', ['id' => $our_team->id] ) }}"><i
                                                class="fa fa-trash fa-2x" style="color:red"
                                                title="Delete Products-Brands"></i></a>
                                        
                                        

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