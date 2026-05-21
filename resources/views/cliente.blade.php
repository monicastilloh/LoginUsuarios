<!DOCTYPE html>
<html>
<head>
    <title>Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>👤 Panel Cliente</h3>
        <a href="/logout" class="btn btn-danger">Salir</a>
    </div>

    <div class="card shadow p-4">

        <h5 class="mb-3">Bienvenido</h5>

        <p><strong>Nombre:</strong> {{ session('user')->name }}</p>
        <p><strong>Correo:</strong> {{ session('user')->email }}</p>
        <p>
            <strong>Rol:</strong>
            <span class="badge bg-success">
                {{ session('user')->role }}
            </span>
        </p>

    </div>

</div>

</body>
</html>