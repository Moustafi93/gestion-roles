<?php

namespace App\Http\Controllers;
use App\Models\Microfinance;
use Illuminate\Http\Request;

class MicrofinanceController extends Controller
{
    //

    // Afficher la liste
    public function index()
    {
        $microfinances = Microfinance::all();
        return view('microfinances.index', compact('microfinances'));
    }

    // Formulaire de création
    public function create()
    {
        return view('microfinances.create');
    }

    // Enregistrer une microfinance
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'contact' => 'required|string|max:50',
        ]);

        Microfinance::create([
            'nom' => $request->nom,
            'adresse' => $request->adresse,
            'contact' => $request->contact,
            'is_active' => true,
            'created_by' => auth()->id() ?? null,
        ]);

        return redirect()->route('microfinances.index')->with('success', 'Microfinance créée avec succès.');
    }

    // Formulaire d’édition
    public function edit(Microfinance $microfinance)
    {
        return view('microfinances.edit', compact('microfinance'));
    }

    // Mettre à jour
    public function update(Request $request, Microfinance $microfinance)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'contact' => 'required|string|max:50',
        ]);

        $microfinance->update([
            'nom' => $request->nom,
            'adresse' => $request->adresse,
            'contact' => $request->contact,
            'updated_by' => auth()->id() ?? null,
        ]);

        return redirect()->route('microfinances.index')->with('success', 'Microfinance mise à jour avec succès.');
    }

    // Supprimer
    public function destroy(Microfinance $microfinance)
    {
        $microfinance->delete();
        return redirect()->route('microfinances.index')->with('success', 'Microfinance supprimée avec succès.');
    }
}
