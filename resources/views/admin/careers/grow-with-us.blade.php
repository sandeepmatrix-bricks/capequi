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
							<form action="{{route('admin.grow_with_us_update')}}" method="post">
							{{csrf_field()}}
							    <div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-12">
												<label>Title<span class="text-danger"> *</span></label>
												<input type class="form-control" name="grow_with_title" required value="{{$fetch_description->grow_with_title}}">
											</div>
										</div>
										
									</div>
								</div>
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-12">
												<label>Main Description<span class="text-danger"> *</span></label>
												<textarea class="form-control" name="grow_with_description" required>{{$fetch_description->description}}</textarea>
											</div>
										</div>
										
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<button type="submit" name="submit" class="btn btn-primary btn-sm waves-effect waves-light">Update</button>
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