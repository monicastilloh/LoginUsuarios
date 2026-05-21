<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UsuarioController extends Controller
{
    public function admin()
    {
        if (!session('user')) return redirect('/');

        $users = User::all();
        return view('admin', compact('users'));
    }

    public function trabajador()
    {
        if (!session('user')) return redirect('/');

        $users = User::all();
        return view('trabajador', compact('users'));
    }

    public function cliente()
    {
        if (!session('user')) return redirect('/');

        return view('cliente');
    }

    public function eliminar($id)
    {
        User::destroy($id);
        return back();
    }

    public function editar($id)
    {
        $user = User::findOrFail($id);
        return view('editar', compact('user'));
    }

    public function actualizar(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        $user->save();

        return redirect('/admin');
    }

    public function crear(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:cliente,trabajador,admin'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect('/admin')->with('success', 'Usuario creado correctamente.');
    }
}
