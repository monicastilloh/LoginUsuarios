<!DOCTYPE html>
<html>
<head>
    <title>Trabajador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>👷 Panel Trabajador</h3>
        <a href="/logout" class="btn btn-danger">Salir</a>
    </div>

    <br>
    <h5>Usuarios registrados</h5>
    <br>

    <table class="table table-striped shadow">
        <thead class="table-dark">
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>
                    <span class="badge bg-primary">
                        {{ $u->role }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

</body>
</html>