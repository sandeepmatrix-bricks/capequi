@extends('auth.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Grow with us</h4>
                            
                            
                        </div>
					<!--<a href="" class="btn btn-xs btn-primary" style="float:right; margin-top:-4% !important;">Add New</a>-->
					<div class="table-responsive">
						@if(COUNT($fetch_all_images) > 0)
					        @php $datatable = " datatable"; @endphp
					    @else
					        @php $datatable = ""; @endphp
					    @endif
					    
						<table id="example" class="table table-striped table-bordered display" style="width:100%">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Image</th>
									 
									<th>Action</th>
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($fetch_all_images) > 0)
									@foreach($fetch_all_images as $all_images)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$all_images->image_upload}}</td>
											
											<td>
												

												<a href="{{route('admin.grow_with_us_images_update_show')}}/{{$all_images->id}}" class="btn btn-xs btn-primary" title="Update" onclick="confirm_delete({{$all_images->id}})"><i class="fa fa-pencil fa-2x" aria-hidden="true"></i></a>
												
												
											</td>
										</tr> 
									@endforeach
								@else
									<tr>
										<td colspan="4" class="text-danger text-center">List Is Empty!</td>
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