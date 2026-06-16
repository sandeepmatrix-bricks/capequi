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
							<form action="{{route('admin.life_at_capequi_insert')}}" method="post" enctype="multipart/form-data">
							{{csrf_field()}}
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-6">
												<label>Title <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="title" placeholder="Enter Title" required>
											</div>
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
									<th>Title</th>
									<th>Image</th> 
									<th>Action</th>
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($fetch_life_at_capequi) > 0)
									@foreach($fetch_life_at_capequi as $life_at_capequi)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$life_at_capequi->title}}</td>
											<td>{{$life_at_capequi->image_upload}}</td>
											<td>
												

												<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete" onclick="confirm_delete({{$life_at_capequi->id}})"><i class="fa fa-trash fa-2x" aria-hidden="true"></i></a>
												
												

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this?");
														
														if(confirmation)
														{
															window.location.href = "{{route('admin.life_at_capequi_delete')}}/"+id;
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