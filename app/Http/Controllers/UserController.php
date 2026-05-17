<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'coordinador') abort(403, 'Acceso denegado');
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'coordinador') abort(403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:analista,coordinador',
            'password' => 'required|min:6',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);
        return back()->with('success', 'Usuario registrado exitosamente.');
    }

    public function update(Request $request, User $user)
    {
        if (auth()->user()->role !== 'coordinador') abort(403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role' => 'required|in:analista,coordinador',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);
        return back()->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy(User $user)
    {
        if (auth()->user()->role !== 'coordinador') abort(403);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminarte a ti mismo.');
        }
        $user->delete();
        return back()->with('success', 'Usuario eliminado exitosamente.');
    }
}
