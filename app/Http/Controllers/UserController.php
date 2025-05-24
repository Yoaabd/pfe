<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cmp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
{
    $users = User::with('cmp')->get();  // جلب المستخدمين مع cmp
    $cmps = Cmp::all();

    return view('comptes', compact('users', 'cmps'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
        'role'     => 'required|string',
        'cmp_id'   => 'required|exists:cmps,id',
    ]);

    $validated['password'] = bcrypt($validated['password']);

    User::create($validated);

    return redirect()->route('users.index')->with('success', 'Utilisateur ajouté avec succès.');
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email,' . $id,
        'role'     => 'required|string',
        'cmp_id'   => 'required|exists:cmps,id',
        'password' => 'nullable|string|min:6|confirmed',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->role = $request->role;
    $user->cmp_id = $request->cmp_id;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès.');
}


    // حذف المستخدم
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('comptes')->with('success', 'Utilisateur supprimé avec succès.');
    }
   
}