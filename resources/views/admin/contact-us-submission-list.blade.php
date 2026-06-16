@extends('auth.dashboard')

@section('content')



<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="box-content">

                        <div class="text-left">
                            <h4>Contact us Submissions</h4>
                            
                            
                        </div>
                        
                        
                    </div>
                    <div class="box-content" >
                        <div class="box-title-container" style="margin-bottom: 15px;align-items: center;justify-content: space-between;display: flex;">
                            
                        </div>
                        
                        <table id="example" class="table table-striped table-bordered display" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email ID</th>
                                    <th>Phone Number</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 1; @endphp
                                @foreach($fetch_all_submissions as $all_submission)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $all_submission->first_name }}</td>
                                    <td>
                                        {{ $all_submission->last_name }}
                                    </td>
                                    <td>
                                       
                                       {{ $all_submission->email_id }}
                                    </td>
                                    <td>
                                        {{ $all_submission->phone_number }}
                                    </td>
                                    <td>
                                        {{ $all_submission->intro }}
                                    </td>
                                    
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection