<!DOCTYPE html>
<html>
<head>
    <title>Capequi - Get in Touch</title>
</head>
<body>
    <div style="font-family: Arial, sans-serif; margin: 0 auto; max-width: 600px; padding: 20px; border: 1px solid #ddd;">
        <center><img src="https://anvaya.online/capequi/public/assets/frontend/images/home/logo.png" style="width:30% !important; height:30% important;"></center>
        <h1 style="color: #333;">Get in Touch Submission</h1>
        <p style="color: #555;">
            Name : {{$full_name}}
            
        </p>
        <p style="color: #555;">
            Email : {{$email_id}}
            
        </p>
        <p style="color: #555;">
            Phone : {{$phone_number}}
            
        </p>
        <p style="color: #555;">
            Location : {{$location}}
            
        </p>
        <p style="color: #555;">
            Message : {!! $message_content !!}
            
        </p>
        
    </div>
</body>
</html>