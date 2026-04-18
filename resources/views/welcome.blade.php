<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>RBAC System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: #fff;
        }

        .center-box {
            min-height: 100vh;
        }

        .welcome-text {
            font-size: 2rem;
            font-weight: 600;
        }

        .sub-text {
            font-size: 1rem;
            opacity: 0.9;
        }
    </style>

</head>
<body>

    <div class="container d-flex justify-content-center align-items-center center-box">
        <div class="text-center">
            <h1 class="welcome-text mb-3"> Welcome to Role-Based Access Control (RBAC) </h1>

            <p class="sub-text"> Using Laravel Breeze & Spatie Permission Package </p>

            <div class="mt-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-light px-4">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light px-4 me-2">Login</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-outline-light px-4">Register</a>
                    @endif
                @endauth
            </div>
            
        </div>
    </div>

</body>
</html>