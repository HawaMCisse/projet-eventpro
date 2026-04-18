<!doctype html>

<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>EvenPro Dashboard</title>

```
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- CSS LOCAL -->
<link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">

<!-- CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css">
```

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

```
<!-- NAVBAR -->
<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <span class="navbar-brand">EvenPro</span>
    </div>
</nav>

<!-- SIDEBAR -->
<aside class="app-sidebar bg-body-secondary shadow">
    <div class="sidebar-brand">
        <a href="#" class="brand-link">
            <span class="brand-text">EvenPro</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <ul class="nav flex-column p-3">
            <li class="nav-item">
                <a href="/" class="nav-link">Dashboard</a>
            </li>
            <li class="nav-item">
                <a href="/evenements" class="nav-link">Evénements</a>
            </li>
            <li class="nav-item">
                <a href="/organisateurs" class="nav-link">Organisateurs</a>
            </li>
        </ul>
    </div>
</aside>

<!-- CONTENU -->
<main class="app-main p-3">
    @yield('content')
</main>
```

</div>

<!-- JS LOCAL -->

<script src="{{ asset('js/adminlte.js') }}"></script>

<!-- CDN -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"></script>

</body>
</html>
