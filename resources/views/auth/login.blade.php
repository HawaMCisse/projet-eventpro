<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="login-page bg-body-secondary">

<div class="login-box">

    <div class="card card-outline card-primary">

        <!-- HEADER -->
        <div class="card-header text-center">
            <h1><b>Event</b>Pro</h1>
        </div>

        <!-- BODY -->
        <div class="card-body login-card-body">

            <p class="login-box-msg">Sign in to start your session</p>

            <!-- FORM LARAVEL -->
            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <!-- EMAIL -->
                <div class="input-group mb-2">
                    <div class="form-floating">
                        <input type="email" name="email" class="form-control" id="loginEmail" placeholder="Email" required>
                        <label for="loginEmail">Email</label>
                    </div>
                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>
                </div>

                <!-- PASSWORD -->
                <div class="input-group mb-2">
                    <div class="form-floating">
                        <input type="password" name="password" class="form-control" id="loginPassword" placeholder="Password" required>
                        <label for="loginPassword">Password</label>
                    </div>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                </div>

                <!-- BUTTON -->
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100">
                            Sign In
                        </button>
                    </div>
                </div>

            </form>

            <!-- LINKS -->
            <p class="mt-3">
               <a href="{{ route('password.request') }}">
    I forgot my password
</a>
            </p>

            <p class="mb-0">
                <a href="{{ route('register') }}" class="text-center">
                    Register a new membership
                </a>
            </p>

        </div>
    </div>

</div>

<!-- JS -->
<script src="{{ asset('js/adminlte.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>