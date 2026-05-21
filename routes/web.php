<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


// LOGIN VISTA
Route::get('/', function () {
    return view('login');
});

// LOGIN PROCESO
Route::post('/login', function (Request $request) {

    $user = User::where('email', $request->email)->first();

    if (!$user || !\Hash::check($request->password, $user->password)) {
        return back()->with('error', 'Credenciales incorrectas');
    }

    session(['user' => $user]);

    if ($user->role == 'admin') return redirect('/admin');
    if ($user->role == 'trabajador') return redirect('/trabajador');

    return redirect('/cliente');
});

// LOGOUT
Route::get('/logout', function () {
    session()->forget('user');
    return redirect('/');
});

// VISTAS
Route::get('/admin', [App\Http\Controllers\UsuarioController::class, 'admin']);
Route::get('/trabajador', [App\Http\Controllers\UsuarioController::class, 'trabajador']);
Route::get('/cliente', [App\Http\Controllers\UsuarioController::class, 'cliente']);

// CRUD
Route::get('/editar/{id}', [App\Http\Controllers\UsuarioController::class, 'editar']);
Route::post('/actualizar/{id}', [App\Http\Controllers\UsuarioController::class, 'actualizar']);
Route::get('/eliminar/{id}', [App\Http\Controllers\UsuarioController::class, 'eliminar']);
Route::get('/dashboard', function () {
    if (!session('user')) return redirect('/');

    $user = session('user');

    if ($user->role == 'admin') return redirect('/admin');
    if ($user->role == 'trabajador') return redirect('/trabajador');

    return redirect('/cliente');
});
// CREAR USUARIO
Route::post('/crear', [App\Http\Controllers\UsuarioController::class, 'crear']);