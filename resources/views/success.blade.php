<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success!</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { padding: 20px; border: 1px solid #4CAF50; background-color: #f0fff0; border-radius: 5px; }
        h1 { color: #4CAF50; }
    </style>
</head>
<body>

    <div class="container">
        <h1>Welcome, {{ $name }}!</h1>
        
        <p>Your registration was successful.</p>

        <p><a href="{{ route('register') }}">Go back to registration form</a></p>
    </div>

</body>
</html>