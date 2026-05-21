<!DOCTYPE html>
<html>
<head>
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h3>✏️ Editar Usuario</h3>

    <form method="POST" action="/actualizar/{{ $user->id }}">
        @csrf

        <input class="form-control mb-2" name="name" value="{{ $user->name }}" required>
        <input class="form-control mb-2" name="email" value="{{ $user->email }}" required>

        <select class="form-control mb-2" name="role">
            <option value="cliente" {{ $user->role == 'cliente' ? 'selected' : '' }}>Cliente</option>
            <option value="trabajador" {{ $user->role == 'trabajador' ? 'selected' : '' }}>Trabajador</option>
            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
        </select>

        <button class="btn btn-success">Guardar</button>
        <a href="/admin" class="btn btn-secondary">Volver</a>

    </form>

</div>

</body>
</html>