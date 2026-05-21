<!DOCTYPE html>
<html>
<head>
    <title>Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3> Panel Admin</h3>
        <a href="/logout" class="btn btn-danger">Salir</a>
    </div>

    <!-- FORM CREAR USUARIO -->
    <div class="card p-3 mb-4 shadow">
        <h5>Agregar Usuario</h5>

        <form method="POST" action="/crear">
            @csrf

            <div class="row">
                <div class="col">
                    <input class="form-control" name="name" placeholder="Nombre" required>
                </div>

                <div class="col">
                    <input class="form-control" name="email" placeholder="Correo" required>
                </div>

                <div class="col">
                    <input class="form-control" type="password" name="password" placeholder="Contraseña" required>
                </div>

                <div class="col">
                    <select class="form-control" name="role">
                        <option value="cliente">Cliente</option>
                        <option value="trabajador">Trabajador</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="col">
                    <button class="btn btn-success w-100">Agregar</button>
                </div>
            </div>

        </form>
    </div>

    <!-- TABLA USUARIOS -->
    <table class="table table-bordered shadow">
        <thead class="table-dark">
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>
                    <span class="badge bg-primary">{{ $u->role }}</span>
                </td>
                <td>
                    <a href="/editar/{{ $u->id }}" class="btn btn-warning btn-sm">Editar</a>
                    <a href="/eliminar/{{ $u->id }}" class="btn btn-danger btn-sm">Eliminar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

</body>
</html>