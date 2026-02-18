<!DOCTYPE html>
<html>
<head>
    <title>Email OTP</title>
</head>
<body>
    <h2>Hello 👋</h2>

    <p>Your login OTP is:</p>

    <h1 style="color: green;">{{ $otp }}</h1>

    <p>This OTP is valid for <strong>5 minutes</strong>.</p>

    <p>If you did not request this, please ignore this email.</p>

    <br>
    <p>Thanks,<br>{{ config('app.name') }}</p>
</body>
</html>
