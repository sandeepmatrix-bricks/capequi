@extends('auth.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Jobs Opening</h4>
                            
                            
                        </div>
					<a href="{{route('admin.job_opening_add_new_show')}}" class="btn btn-xs btn-primary" style="float:right; margin-top:-4% !important;">Add New</a>
					<div class="table-responsive">
						@if(COUNT($job_openings_fetch) > 0)
					        @php $datatable = " datatable"; @endphp
					    @else
					        @php $datatable = ""; @endphp
					    @endif
					    
						<table id="example" class="table table-striped table-bordered display" style="width:100%">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Position Name</th>
									 
									<th>Action</th>
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($job_openings_fetch) > 0)
									@foreach($job_openings_fetch as $job_openings)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$job_openings->position_name}}</td>
											
											<td>
												

												<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete" onclick="confirm_delete({{$job_openings->id}})"><i class="fa fa-trash fa-2x" aria-hidden="true"></i></a>
												
												@if($job_openings->status == 1)
													<a href="{{route('admin.job_position_deactivate')}}/{{$job_openings->id}}" class="btn btn-xs btn-danger" title="Deactivate"><i class="fa fa-thumbs-down fa-2x" aria-hidden="true"></i></a>
												@else
													<a href="{{route('admin.job_position_activate')}}/{{$job_openings->id}}" class="btn btn-xs btn-success" title="Activate"><i class="fa fa-thumbs-up fa-2x" aria-hidden="true"></i></a>
												@endif

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this Job Opening?");
														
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
@endsection				
