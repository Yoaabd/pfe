<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use App\Models\Cmp;
use App\Models\User;
use App\Models\Entreprise;
use Illuminate\Http\Request;

class ProjetController extends Controller
{
    public function index()
    {
        $projets = Projet::with(['cmp', 'entreprise'])->get(); // علاقات لو موجودة
        $cmps = Cmp::all();
        $surveillants = User::role('Surveillant')->get(); // assuming Spatie roles
        $entreprises = Entreprise::all();

        return view('projets', compact('projets', 'cmps', 'surveillants', 'entreprises'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titreprojet' => 'required|string|max:255',
            'datedebut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:datedebut',
            'duree' => 'required|integer',
            'etatprojet' => 'required|in:en cours,suspendu,finalisé',
            'cmp_id' => 'required|integer',
            'surveillant_id' => 'nullable|integer',
            'id_entreprise' => 'required|integer',
        ]);

        Projet::create($validated);

        return redirect()->back()->with('success', 'Projet ajouté avec succès.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'titreprojet' => 'required|string|max:255',
            'datedebut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:datedebut',
            'duree' => 'required|integer',
            'etatprojet' => 'required|in:en cours,suspendu,finalisé',
            'cmp_id' => 'required|integer',
            'surveillant_id' => 'nullable|integer',
            'id_entreprise' => 'required|integer',
        ]);

        $projet = Projet::findOrFail($id);
        $projet->update($validated);

        return redirect()->back()->with('success', 'Projet modifié avec succès.');
    }

    public function destroy($id)
    {
        Projet::destroy($id);
        return redirect()->back()->with('success', 'Projet supprimé avec succès.');
    }
}
