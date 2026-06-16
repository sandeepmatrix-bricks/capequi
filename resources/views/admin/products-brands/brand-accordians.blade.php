@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Accordians-Brands - ({{ $fetch_brand->title }})</h4>
                            <a href="{{ route('product_brands_Show') }}">
                            <button class="btn btn-sm btn-info"
                                                style="margin-top: -6%;margin-left: 437px;">Back </button></a>
                        </div>
                        <form method="post"
                            action="{{ route('brands_accordians_store') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="brand_id" value={{$fetch_brand->id}}>
                            <div class="card-body">
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Accordian Title</label>
                                                <input type="text" class="form-control" name="accordian_name">
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 mt-3 w-100">
                                                <label>Select Layout</label>
                                                <select class="form-control" name="layout">
                                                    <option value="1">Layout 1</option>
                                                    <option value="2">Layout 2</option>
                                                    <option value="3">Layout 3</option>
                                                    <option value="4">Layout 4</option>
                                                    <option value="5">Layout 5</option>
                                                    <option value="6">Layout 6</option>
                                                    <option value="7">Layout 7</option>
                                                </select>
                                                
                                                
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
                                    <th>Accordian Name</th>
                                    <th>Design</th>
                                    <th>Action</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=1; ?>
                                @if(COUNT($fetch_all_brand_accordians) > 0)
                                @foreach($fetch_all_brand_accordians as $all_brand_accordians)
                                <tr>
                                    <td>{{$i++}}</td>
                                    <td>{{ $all_brand_accordians->accordian_name }}</td>
                                    <td>
                                        <form action="{{route('brands_accordians_layout_update')}}" method="post">
                                            {{csrf_field()}}
                                            <input type="hidden" name="accordian_id" value="{{$all_brand_accordians->id}}">
                                            <select name="layout_name">
                                                <option value="1" <?php if($all_brand_accordians->layout == 1){ echo 'selected';} ?>>Layout 1</option>
                                                <option value="2" <?php if($all_brand_accordians->layout == 2){ echo 'selected';} ?>>Layout 2</option>
                                                <option value="3" <?php if($all_brand_accordians->layout == 3){ echo 'selected';} ?>>Layout 3</option>
                                                <option value="4" <?php if($all_brand_accordians->layout == 4){ echo 'selected';} ?>>Layout 4</option>
                                                <option value="5" <?php if($all_brand_accordians->layout == 5){ echo 'selected';} ?>>Layout 5</option>
                                                <option value="6" <?php if($all_brand_accordians->layout == 6){ echo 'selected';} ?>>Layout 6</option>
                                                <option value="7" <?php if($all_brand_accordians->layout == 7){ echo 'selected';} ?>>Layout 7</option>
                                            </select>
                                            <input type="submit" name="submit" value="update">
                                        </form>
                                        </td>
                                    <td>
                                        <a href="{{ route('brands_accordians_update_show', ['id' => $all_brand_accordians->id] ) }}"><i
                                                class="fa fa-edit fa-2x" style="color:blue"
                                                title="Edit-Application-Category"></i></a>
                                        <a onclick="return confirm('Are you sure?')"
                                            href="{{ route('brands_accordian_destory',['id' => $all_brand_accordians->id]) }}"><i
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