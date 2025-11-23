<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Registration</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f4f4f4; padding: 20px; border-radius: 5px;">
        <h1 style="color: #333; margin-top: 0;">Complete Your Registration</h1>
        
        <p>Hello {{ $name }},</p>
        
        <p>Thank you for requesting to register. Please use the following verification code to complete your registration:</p>
        
        <div style="background-color: #fff; border: 2px solid #007bff; border-radius: 5px; padding: 20px; text-align: center; margin: 20px 0;">
            <h2 style="color: #007bff; margin: 0; font-size: 32px; letter-spacing: 5px;">{{ $token }}</h2>
        </div>
        
        <p>This code will expire in 5 minutes.</p>
        
        <p>If you did not request this registration, please ignore this email.</p>
        
        <p style="margin-top: 30px; color: #666; font-size: 14px;">
            Best regards,<br>
            {{ config('app.name') }}
        </p>
    </div>
</body>
</html>

