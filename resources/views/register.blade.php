<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
            background: var(--text-light);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        h2 {
            color: var(--primary-color);
            margin-bottom: 20px;
            font-weight: 700;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: var(--secondary-color);
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            padding: 12px;
            border: 1px solid var(--border-light);
            border-radius: 8px;
            font-size: 1em;
            color: var(--text-dark);
            box-sizing: border-box;
            width: 100%;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(6, 64, 43, 0.2);
            outline: none;
        }

        .error {
            color: #721c24;
            font-size: 0.9em;
            margin-top: 5px;
            display: block;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: var(--text-light);
            border-radius: 8px;
            text-decoration: none;
            width: 100%;
            font-weight: 400;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            font-size: 1em;
        }

        .btn:hover {
            background-color: #053322;
            transform: translateY(-1px);
        }

        .link {
            display: block;
            text-align: center;
            margin-top: 15px;
            margin-left: 0;
            font-size: 0.9em;
            color: var(--primary-color);
            text-decoration: none;
        }

        .link:hover {
            text-decoration: underline;
            color: var(--accent-color);
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>User Registration</h2>

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}">
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}">
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation">
            </div>

            <div>
                <button type="submit" class="btn">Register</button>
                <a href="{{ route('login') }}" class="link">Already have an account? Login</a>
            </div>
        </form>
    </div>

</body>

</html>