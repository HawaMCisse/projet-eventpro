<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Reset Password</title>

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
                Enter your new password
            </p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="input-group mb-3">
                    <div class="form-floating">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                        <label>Email</label>
                    </div>
                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <div class="form-floating">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                        <label>New Password</label>
                    </div>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <div class="form-floating">
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                        <label>Confirm Password</label>
                    </div>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                </div>

                <button class="btn btn-primary w-100">
                    Reset Password
                </button>

            </form>

        </div>
    </div>

</div>

<script src="{{ asset('js/adminlte.js') }}"></script>
</body>
</html>