<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="register-page bg-body-secondary">

<div class="register-box">

    <div class="register-logo">
        <a href="#"><b>Even</b>Pro</a>
    </div>

    <div class="card">

        <div class="card-body register-card-body">

            <p class="register-box-msg">Créer un nouveau compte</p>

            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                <!-- NAME -->
                <div class="input-group mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                    <div class="input-group-text">
                        <span class="bi bi-person"></span>
                    </div>
                </div>

                <!-- EMAIL -->
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>
                </div>

                <!-- PASSWORD -->
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                </div>

                <!-- BUTTON -->
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100">
                            Register
                        </button>
                    </div>
                </div>

            </form>

            <p class="mt-3">
                <a href="{{ route('login') }}">I already have a membership</a>
            </p>

        </div>

    </div>

</div>

<script src="{{ asset('js/adminlte.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>