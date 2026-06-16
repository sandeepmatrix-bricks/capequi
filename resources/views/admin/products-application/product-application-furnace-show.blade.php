@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Furnace</h4>
                            <a href="{{ route('product_brands_Show') }}">
                            <button class="btn btn-sm btn-info"
                                                style="margin-top: -6%;margin-left: 437px;">Back </button></a>
                        </div>
                        <form method="post"
                            action="{{ route('product_application_furnace_insert_data') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="application_id" value="12">
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Image Upload</label>
                                                <input type="file" class="form-control" name="image_upload">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Description</label>
                                                <textarea class="form-control" id="editor" name="description"></textarea>
                                                
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-md btn-info" type="submit" name="submit"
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
                                    <th>Image</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=1; ?>
                                @foreach($fetch_application_furnace as $application_furnace)
                                <tr>
                                    <td>{{$i++}}</td>
                                    <td><img src="{{asset('public/application/furnace')}}/{{$application_furnace->image_upload}}"></td>
                                    <td>
                                        {!! $application_furnace->description !!}
                                        </td>
                                    <td>
                                        <a href="{{ route('product_application_furnace_edit_Show', ['id' => $application_furnace->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit Products-Brands"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('product_application_furnace_delete', ['id' => $application_furnace->id] ) }}"><i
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