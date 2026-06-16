@extends('auth.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Edit SEO tag</h4>
                            
                            
                        </div>
							<form action="{{route('admin.edit_seo_tags')}}" method="post">
							{{csrf_field()}}
								<input type="hidden" name="tag_id" value="{{ $fetch_seo_tag_details->id }}">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-12">
												<label>Page Name <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="page_name" placeholder="Enter Your Page Name" value="{{ $fetch_seo_tag_details->page_name }}" required>
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Page URL <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="page_url" placeholder="Enter Your Page URL" value="{{ $fetch_seo_tag_details->page_url }}" required>
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Meta Title</label>
												<input type="text" class="form-control" name="meta_title" placeholder="Enter Your Meta Title" value="{{ $fetch_seo_tag_details->meta_title }}">
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Meta Description</label>
												<input type="text" class="form-control" name="meta_description" placeholder="Enter Your Meta Description" value="{{ $fetch_seo_tag_details->meta_description }}">
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Meta Keywords</label>
												<input type="text" class="form-control" name="meta_keywords" placeholder="Enter Your Meta Keywords" value="{{ $fetch_seo_tag_details->meta_keywords }}">
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Meta Author</label>
												<input type="text" class="form-control" name="meta_author" placeholder="Enter Your Meta Author" value="{{ $fetch_seo_tag_details->meta_author }}">
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Canonical Tag</label>
												<input type="text" class="form-control" name="canonical_tag" placeholder="Enter Your Canonical Tag" value="{{ $fetch_seo_tag_details->canonical_tag }}">
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Hreflang Tag</label>
												<input type="text" class="form-control" name="hreflang_tag" placeholder="Enter Your Hreflang Tag" value="{{ $fetch_seo_tag_details->hreflang_tag }}">
											</div>
										</div>
										
										<div class="form-group row">
											<div class="col-md-12">
												<label>Og Tags</label>
												<input type="text" class="form-control" name="og_tags" placeholder="Enter Your Og Tags" value="{{ $fetch_seo_tag_details->og_tags }}">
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
						</div>
					</div>
				</div>
			</div>
		</div>
		@endsection