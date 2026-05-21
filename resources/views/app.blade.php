<!DOCTYPE html>
<html>
<head>
    <title>LoginUsuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Sistema</span>

    <form method="POST" action="/logout">
        @csrf
        <button class="btn btn-danger btn-sm">Cerrar sesión</button>
    </form>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>