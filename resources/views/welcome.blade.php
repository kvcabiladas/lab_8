<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Blog App</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #06402b;
            --secondary-color: #34495e;
            --accent-color: #f39c12;
            --background-light: #ecf0f1;
            --text-dark: #2c3e50;
            --text-light: #ffffff;
            --border-light: #bdc3c7;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--background-light);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: var(--text-dark);
        }

        .container {
            text-align: center;
            background: var(--text-light);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 100%;
        }

        h1 {
            color: var(--primary-color);
            margin-bottom: 2rem;
            font-weight: 700;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: var(--text-light);
            border-radius: 8px;
            text-decoration: none;
            margin: 0.5rem;
            transition: background-color 0.3s ease, transform 0.2s ease;
            font-weight: 400;
            font-size: 0.95em;
            cursor: pointer;
            border: none;
        }

        .btn:hover {
            background-color: #053322;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: var(--secondary-color);
        }

        .btn-secondary:hover {
            background-color: #2c3e50;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Text removed as per request -->

        <div>
            @auth
                <h2 style="color: var(--primary-color); margin-bottom: 20px;">Welcome Back!</h2>
                <a href="{{ route('posts.index') }}" class="btn">Go to Blog</a>
            @else
                <h1 style="margin-bottom: 30px;">Welcome</h1>
                <a href="{{ route('register') }}" class="btn">Register</a>
                <a href="{{ route('login') }}" class="btn btn-secondary">Login</a>
            @endauth
        </div>
    </div>
</body>

</html>