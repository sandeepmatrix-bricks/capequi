@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Inner Page Banners</h4>
                            
                            
                        </div>
                        <form method="post"
                            action="{{ route('inner_page_banner_insert') }}"
                            enctype="multipart/form-data">
                            @csrf
                            
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Select Page</label>
                                                <select name="page_title" class="form-control">
                                                    <option value="about">About</option>
                                                    <option value="solutions">Solutions</option>
                                                    <option value="news_events">News & Events</option>
                                                    <option value="careers">Careers</option>
                                                    <option value="contacts">Contacts</option>
                                                    <option value="sustainability">Sustainability</option>
                                                </select>
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Image Upload</label>
                                                <input type="file" name="image_upload" class="form-control">
                                                
                                                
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
                                    <th>Page Title</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=1; ?>
                                @if($fetch_inner_page_banner->count() >= 1)
                                @foreach($fetch_inner_page_banner as $inner_page_banner)
                                <tr>
                                    <td>{{$i++}}</td>
                                    <td>{{ $inner_page_banner->page_title }}</td>
                                    <td>{{ $inner_page_banner->image_upload }}</td>
                                    
                                    <td>
                                        <a href="{{route('inner_page_banner_edit_Show')}}/{{$inner_page_banner->id}}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit-Application-Category"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('inner_page_banner_destory',['id' => $inner_page_banner->id]) }}"><i
                                                class="fa fa-trash fa-2x" style="color:red"></i></a>
                                        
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