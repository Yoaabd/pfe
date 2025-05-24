<?php

namespace App\Http\Controllers;

use App\Models\Surveillant;
use App\Models\User;
use Illuminate\Http\Request;

class SurveillantController extends Controller
{
     public function index()
    {
        $surveillants = Surveillant::with('user:id,name')->get()->map(function ($s) {
            $s->user_name = $s->user?->name;
            return $s;
        });

        $users = User::role('surveillant')->pluck('name', 'id');

        return view('surveillant', compact('surveillants', 'users'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'telephone' => 'required|string|max:10',
            'user_id' => 'required|exists:users,id|unique:surveillants,user_id',
        ]);

        Surveillant::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'user_id' => $request->user_id,
        ]);

        return redirect()->route('surveillants.index')->with('success', 'Surveillant ajouté avec succès.');
    }

    public function update(Request $request, $id)
    {
        $surveillant = Surveillant::findOrFail($id);

        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'telephone' => 'required|string|max:10',
            'user_id' => 'required|exists:users,id|unique:surveillants,user_id,' . $id,
        ]);

        $surveillant->update($request->only(['nom', 'prenom', 'telephone', 'user_id']));

        return redirect()->route('surveillants.index')->with('success', 'Surveillant mis à jour.');
    }

    public function destroy($id)
    {
        $surveillant = Surveillant::findOrFail($id);
        $surveillant->delete();

        return redirect()->route('surveillants.index')->with('success', 'Surveillant supprimé.');
    }
}
