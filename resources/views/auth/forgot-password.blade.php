<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Forgot Password</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="login-page bg-body-secondary">

<div class="login-box">

    <div class="card card-outline card-primary">

        <div class="card-header text-center">
            <h1><b>Even</b>Pro</h1>
        </div>

        <div class="card-body login-card-body">

            <p class="login-box-msg">
                Enter your email to reset your password
            </p>

            <!-- MESSAGE -->
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="input-group mb-3">
                    <div class="form-floating">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                        <label>Email</label>
                    </div>
                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>
                </div>

                <button class="btn btn-primary w-100">
                    Send Reset Link
                </button>

            </form>

            <p class="mt-3 text-center">
                <a href="{{ route('login') }}">Back to login</a>
            </p>

        </div>
    </div>

</div>

<script src="{{ asset('js/adminlte.js') }}"></script>
</body>
</html>