<!DOCTYPE html>
<html>
<head>
    <title>Capequi - User Details</title>
</head>
<body>
    <div style="font-family: Arial, sans-serif; margin: 0 auto; max-width: 600px; padding: 20px; border: 1px solid #ddd;">
        <center><img src="https://capequi.com/public/assets/frontend/images/home/logo.png" style="width:30% !important; height:30% important;"></center>
        
        <hr style="border: 1px solid #ddd; margin: 20px 0;">

                    
        
            
            
            
            
        
        <body>
        
            <h4>User Details:-</h4>

            <p><strong>Name:</strong> {{ $user_name }}</p>
            <p><strong>Email:</strong> {{ $user_email }}</p>
            <p><strong>Phone:</strong> {{ $phone }}</p>
             @if(isset($brand_title) && $brand_title)
            <p><strong>Brand Title:</strong> {{ $brand_title }}</p>
            @endif
            @if($accordian_name != 'undefined')        
            <p><strong>Accordian:</strong> {{ $accordian_name }}</p>    
             @endif    
                
                
                    
               
        </body>
        
    </div>
</body>
</html>
