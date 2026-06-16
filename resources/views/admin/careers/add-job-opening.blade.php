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
							<form action="{{route('admin.submit_job_position')}}" method="post">
							{{csrf_field()}}
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-12">
												<label>Position Name <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="position_name" placeholder="Enter Job Position Name" required>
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
		</div>
		@endsection