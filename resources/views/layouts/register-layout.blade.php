<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Taskleader | Register</title>

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendors.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}">

    <style>
        body { background:#f8fafc; }

        .auth-card {
            border-radius: 1.25rem;
            box-shadow: 0 30px 60px rgba(0,0,0,.08);
        }

        .auth-form {
            padding: 3.5rem 4rem;
        }

        .auth-logo {
            width: 64px;
            height: 64px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: -3rem auto 1.5rem;
        }

        .auth-logo img {
            max-width: 36px;
        }

        @media (max-width: 768px) {
            .auth-form {
                padding: 2rem;
            }
        }
    </style>
</head>

<body>

<main class="min-vh-100 d-flex align-items-center">
    <div class="container">

        {{-- WIDER COLUMN --}}
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-12">
                <div class="card auth-card bg-white">
                    <div class="auth-form position-relative">

                        <div class="auth-logo">
                            <img src="{{ asset('assets/images/logo-abbr.png') }}" alt="Logo">
                        </div>

                        <h2 class="fw-bold mb-1 text-center">Create your account</h2>
                        <p class="text-muted mb-4 text-center">
                            Complete the steps below to get started.
                        </p>

                        {{-- FORM CONTENT --}}
                        {{ $slot }}

                        <div class="text-center mt-5 text-muted">
                            Already have an account?
                            <a href="{{ route('login') }}" class="fw-semibold text-primary">
                                Login
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<script src="{{ asset('assets/vendors/js/vendors.min.js') }}"></script>
<script src="{{ asset('assets/js/common-init.min.js') }}"></script>

</body>
</html>
