<?php

namespace App\Http\Controllers;

use App\Models\Entreprise;
use Illuminate\Http\Request;

class EntrepriseController extends Controller
{
    public function index()
    {
        $entreprises = Entreprise::all();
        return view('entreprise', compact('entreprises'));
    }

   public function store(Request $request)
{
    $request->validate([
        'nom_entreprise' => 'required|string|max:255',
        'nom_entrepreneur' => 'nullable|string|max:255',
    ]);

    Entreprise::create($request->only('nom_entreprise', 'nom_entrepreneur'));

    return redirect()->route('entreprises.index');
}

public function update(Request $request, Entreprise $entreprise)
{
    $request->validate([
        'nom_entreprise' => 'required|string|max:255',
        'nom_entrepreneur' => 'nullable|string|max:255',
    ]);

    $entreprise->update($request->only('nom_entreprise', 'nom_entrepreneur'));

    return redirect()->route('entreprises.index');
}


    public function destroy(Entreprise $entreprise)
    {
        $entreprise->delete();
        return redirect()->route('entreprises.index');
    }
}
