<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use App\Models\Microfinance;

use Illuminate\Http\Request;

class AgenceController extends Controller
{
    //
    // Afficher la liste des agences
    public function index()
    {
        $agences = Agence::with('microfinance')->get();
        return view('agences.index', compact('agences'));
    }

    // Formulaire de création
    public function create()
    {
        // 🔹 On récupère toutes les microfinances existantes
        $microfinances = Microfinance::all();

        return view('agences.create', compact('microfinances'));
    }

    // Enregistrer une nouvelle agence
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'code' => 'required',
            'adresse' => 'required',
            'contact' => 'required',
            'microfinance_id' => 'required|exists:microfinances,id',
        ]);

        Agence::create($request->all());

        return redirect()->route('agences.index')->with('success', 'Agence créée avec succès.');
    }
}
