<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'RBAC System')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        .auth-box {
            width: 100%;
            max-width: 420px;
            padding: 30px;
            border-radius: 15px;

            /* Glass effect */
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);

            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        }

        .auth-box h3 {
            font-weight: 600;
        }

        .auth-box a {
            color: #fff;
            text-decoration: underline;
        }

        /* Transparent Inputs */
        .form-control {
            background: transparent !important;
            border: 1px solid rgba(255,255,255,0.4);
            color: #fff;
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.7);
        }

        .form-control:focus {
            background: transparent;
            box-shadow: none;
            border-color: #fff;
            color: #fff;
        }

        .input-group-text {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.4);
            border-left: none;
            color: #fff;
            cursor: pointer;
        }

        .btn-white {
            background: #fff;
            color: #333;
            font-weight: 500;
        }

        .btn-white:hover {
            background: #f1f1f1;
        }

        .login-separater span {
            font-size: 12px;
            opacity: 0.8;
        }

        hr {
            border-color: rgba(255,255,255,0.3);
        }

        label {
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .btn-login {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255,255,255,0.4);
            color: #fff;
            backdrop-filter: blur(10px);
        }

        .btn-login:hover {
            background: rgba(255,255,255,0.25);
        }

        .toggle-password {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.4);
            color: #fff;
        }

        .toggle-password:hover {
            background: rgba(255,255,255,0.1);
        }

    </style>
</head>

<body>

<div class="auth-box">
    @yield('auth-content')
</div>

<script>
    document.querySelectorAll('.toggle-password').forEach(toggle => {
        toggle.addEventListener('click', function () {

            const input = this.closest('.input-group').querySelector('input');
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bx-hide');
                icon.classList.add('bx-show');
            } else {
                input.type = 'password';
                icon.classList.remove('bx-show');
                icon.classList.add('bx-hide');
            }
        });
    });
</script>

</body>
</html>