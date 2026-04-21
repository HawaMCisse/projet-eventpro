<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">
</head>

<body class="register-page bg-body-secondary">

<div class="register-box">

    <div class="card card-outline card-primary">

        <div class="card-header text-center">
            <h1><b>Even</b>Pro</h1>
        </div>

        <div class="card-body">

            <p class="login-box-msg">Créer un nouveau compte</p>

            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                <!-- NAME -->
                <div class="input-group mb-2">
                    <input type="text" name="name" class="form-control" placeholder="Nom" required>
                </div>

                <!-- EMAIL -->
                <div class="input-group mb-2">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>

                <!-- PASSWORD -->
                <div class="input-group mb-2">
                    <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
                </div>

                <!-- BUTTON -->
                <button type="submit" class="btn btn-primary w-100">
                    Register
                </button>

            </form>

            <p class="mt-3">
                <a href="{{ route('login') }}">J'ai déjà un compte</a>
            </p>

        </div>
    </div>

</div>

</body>
</html>