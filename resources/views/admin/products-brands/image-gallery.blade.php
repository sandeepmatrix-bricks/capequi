@extends('auth.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Image Gallery</h4>
                            
                            
                        </div>
							<form action="{{route('admin.image_gallery_insert')}}" method="post" enctype="multipart/form-data">
							{{csrf_field()}}
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											
											<div class="col-md-6">
												<label>Image Upload <span class="text-danger"> *</span></label>
												<input type="file" class="form-control" name="image_upload" required>
											</div>
										</div>
										
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<button type="submit" name="submit" class="btn btn-primary btn-sm waves-effect waves-light">Submit</button>
									</div>
								</div>
							</form>
							
							<div class="table-responsive">
					
					    
						<table id="example" class="table table-striped table-bordered display" style="width:100%">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Image</th>
									<th>Image Path</th> 
									<th>Action</th>
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($fetch_all_images) > 0)
									@foreach($fetch_all_images as $all_images)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td><img src="{{asset('public/images')}}/{{$all_images->image_upload}}" style="width:50% !important;"></td>
											<td>https://capequi.com/public/images/{{$all_images->image_upload}}</td>
											<td>
												

												<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete" onclick="confirm_delete({{$all_images->id}})"><i class="fa fa-trash fa-2x" aria-hidden="true"></i></a>
												
												@if($all_images->status == 1)
													<a href="{{route('admin.job_position_deactivate')}}/{{$all_images->id}}" class="btn btn-xs btn-danger" title="Deactivate"><i class="fa fa-thumbs-down fa-2x" aria-hidden="true"></i></a>
												@else
													<a href="{{route('admin.job_position_activate')}}/{{$all_images->id}}" class="btn btn-xs btn-success" title="Activate"><i class="fa fa-thumbs-up fa-2x" aria-hidden="true"></i></a>
												@endif

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this?");
														
														if(confirmation)
														{
															window.location.href = "{{route('admin.job_position_delete')}}/"+id;
														}
													}
												</script>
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
	</div>
</div>
@endsection				
