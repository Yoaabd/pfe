<?php

namespace App\Http\Controllers;

use App\Models\Cmp;
use Illuminate\Http\Request;

class CmpController extends Controller
{
    public function index()
    {
        $cmps = Cmp::all();
        return view('cmp', compact('cmps'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_cmp' => 'required|string|max:255',
            'localisation' => 'nullable|string|max:255',
            'responsable' => 'nullable|string|max:255',
        ]);

        Cmp::create($request->all());

        return redirect()->route('cmps.index')->with('success', 'CMP ajouté avec succès.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom_cmp' => 'required|string|max:255',
            'localisation' => 'nullable|string|max:255',
            'responsable' => 'nullable|string|max:255',
        ]);

        $cmp = Cmp::findOrFail($id);
        $cmp->update($request->all());

        return redirect()->route('cmps.index')->with('success', 'CMP mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $cmp = Cmp::findOrFail($id);
        $cmp->delete();

        return redirect()->route('cmps.index')->with('success', 'CMP supprimé avec succès.');
    }
}
