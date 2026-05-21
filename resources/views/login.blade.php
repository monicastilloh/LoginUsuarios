<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark d-flex justify-content-center align-items-center" style="height:100vh;">

<div class="card p-4 shadow" style="width:300px;">
    <h4 class="text-center">Login</h4>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <input class="form-control mb-2" name="email" placeholder="Correo">
        <input class="form-control mb-2" type="password" name="password" placeholder="Contraseña">

        <button class="btn btn-primary w-100">Entrar</button>
    </form>
</div>

</body>
</html>