@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Event Images</h4>
                            
                        </div>
                        <form method="post"
                            action="{{ route('event_news_images_upload_insert') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="event_id" value="{{$event_id}}">
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Image Upload</label>
                                                <input type="file" class="form-control" name="image_upload[]" multiple>
                                                
                                                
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
                                    
                                    <th>Action</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=1; ?>
                                @if($fetch_event_images->count() >= 1)
                                @foreach($fetch_event_images as $evewnt_images)
                                <tr>
                                    <td>{{$i++}}</td>
                                    <td>{{$evewnt_images->image_upload}}</td>
                                    
                                    <td>
                                        
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('event_news_images_destroy',['id' => $evewnt_images->id]) }}"><i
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



@endsection