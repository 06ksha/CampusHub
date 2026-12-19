
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>CampusHub Email Verification</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9e7c7; padding: 30px;">

    <div style="max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 12px;">

        <h2 style="color: #684f48; text-align: center;">
            Welcome to CampusHub!
        </h2>

        <p>Hello,</p>

        <p>
            Thank you for registering with CampusHub.
            Please use the verification code below to verify your email address.
        </p>

        <h1 style="text-align: center; color: #684f48; letter-spacing: 8px;">
            {{ $otp }}
        </h1>

        <p>
            This verification code will expire in <strong>10 minutes</strong>.
        </p>

        <p>
            If you did not request this code, you can ignore this email.
        </p>

        <p style="color: #777;">
            Regards,<br>
            CampusHub Team
        </p>

    </div>

</body>
</html>
