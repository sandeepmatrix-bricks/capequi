@extends('auth.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>List SEO tags</h4>
                            
                            
                        </div>
					<div class="table-responsive">
						@if(COUNT($list_seo_tags) > 0)
					        @php $datatable = " datatable"; @endphp
					    @else
					        @php $datatable = ""; @endphp
					    @endif
					    
						<table id="example" class="table table-striped table-bordered display" style="width:100%">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Page Name</th>
									<th>Date</th> 
									<th>Action</th>
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_seo_tags) > 0)
									@foreach($list_seo_tags as $list_seo_tags_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_seo_tags_ind->page_name}}</td>
											<td>{{date('d M Y', strtotime($list_seo_tags_ind->created_at))}}</td> 
											<td>
												<a href="{{route('admin.view_seo_tags_details',['id' => $list_seo_tags_ind->id])}}" class="btn btn-xs btn-warning" title="Edit"><i class="fa fa-pencil fa-2x" aria-hidden="true"></i></a>

												<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete" onclick="confirm_delete({{$list_seo_tags_ind->id}})"><i class="fa fa-trash fa-2x" aria-hidden="true"></i></a>
												
												@if($list_seo_tags_ind->status == 1)
													<a href="{{route('admin.deactivate_seo_tags')}}/{{$list_seo_tags_ind->id}}" class="btn btn-xs btn-danger" title="Deactivate"><i class="fa fa-thumbs-down fa-2x" aria-hidden="true"></i></a>
												@else
													<a href="{{route('admin.activate_seo_tags')}}/{{$list_seo_tags_ind->id}}" class="btn btn-xs btn-success" title="Activate"><i class="fa fa-thumbs-up fa-2x" aria-hidden="true"></i></a>
												@endif

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this SEO tag?");
														
														if(confirmation)
														{
															window.location.href = "{{route('admin.delete_seo_tags')}}/"+id;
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
