<!DOCTYPE html>
<html>
<head>
    <title>Capequi - Career Application</title>
</head>
<body>
    <div style="font-family: Arial, sans-serif; margin: 0 auto; max-width: 600px; padding: 20px; border: 1px solid #ddd;">
        <center><img src="https://capequi.com/public/assets/frontend/images/home/logo.png" style="width:30% !important; height:30% important;"></center>
        <h1 style="color: #333;">Career Application Submission</h1>
        <p style="color: #555;">
            Name : {{$first_name}} {{$last_name}}
            
        </p>
        <p style="color: #555;">
            Email : {{$email_id}}
            
        </p>
        <p style="color: #555;">
            Phone : {{$phone_number}}
            
        </p>
        <p style="color: #555;">
            City : {{$city}}
            
        </p>
        <p style="color: #555;">
            Position : {{$position_name}}
            
        </p>
        <p style="color: #555;">
            Message : {!! $intro !!}
            
        </p>
        <p style="color: #555;">
            Uploaded Resume : <a href="https://capequi.com/public/career-application/{{$document_src}}" target="_blank">Download</a>
            
        </p>
        
    </div>
</body>
</html>