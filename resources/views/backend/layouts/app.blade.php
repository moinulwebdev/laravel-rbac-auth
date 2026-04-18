<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: #fff;
            padding-top: 20px;
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #fff;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
            padding-left: 25px;
        }

        .sidebar a.active {
            background: rgba(255,255,255,0.2);
            border-left: 4px solid #fff;
            padding-left: 16px !important;
        }

        .main {
            margin-left: 250px;
        }

        .topbar {
            height: 60px;
            background: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .badge-role {
            font-size: 12px;
            background: #1cc88a;
            color: #fff;
            padding: 3px 8px;
            border-radius: 10px;
        }

        .content {
            padding: 20px;
        }

        @media (max-width: 991px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
            }
        }
    </style>

    @stack('style')

</head>

<body>

    @include('backend.layouts.sidebar')
    
    <div class="main">

        <div class="topbar d-flex justify-content-between align-items-center">

            <button class="btn d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                <i class="bx bx-menu fs-3"></i>
            </button>

            <div class="d-flex align-items-center gap-2 ms-auto">
                <div class="text-end">
                    <div><strong>{{ Auth::user()->name }}</strong></div>
                    @if (Auth::user()->roles->isNotEmpty())
                        <div class="badge-role text-center">{{ Auth::user()->roles->pluck('name')->implode(', ') }}</div>
                    @endif
                </div>
            </div>
            
        </div>

        <div class="content">
            @yield('content')
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('script')

</body>
</html>
