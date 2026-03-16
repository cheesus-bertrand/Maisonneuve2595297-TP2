<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiant;
use App\Models\Ville;

class EtudiantController extends Controller
{
    public function index() {
        $etudiants = Etudiant::all();
        return view('etudiants.index', compact('etudiants'));
    }

    public function create()
    {
        $villes = Ville::all();
        $userEmail = auth()->user()->email; // Grab the email from the session

        return view('etudiants.create', compact('villes', 'userEmail'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string',
            'telephone' => 'required|string',
            'email' => 'required|email|unique:etudiants,email',
            'date_de_naissance' => 'required|date',
            'ville_id' => 'required|exists:villes,id',
        ]);

        Etudiant::create([
            'nom' => $request->nom,
            'adresse' => $request->adresse,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'date_de_naissance' => $request->date_de_naissance,
            'ville_id' => $request->ville_id,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('etudiant.index')->with('success', 'Profile created!');
    }        

    public function show(Etudiant $etudiant) {
        return view('etudiants.show', compact('etudiant'));
    }

    public function edit(Etudiant $etudiant) {
        $villes = Ville::all();
        return view('etudiants.edit', compact('etudiant', 'villes'));
    }

    public function update(Request $request, Etudiant $etudiant) {
        $request->validate([
            'nom' => 'required|min:2',
            'email' => 'required|email|unique:etudiants,email,'.$etudiant->id,
            'ville_id' => 'required|exists:villes,id'
        ]);
        $etudiant->update($request->all());
        return redirect()->route('etudiant.show', $etudiant->id)->with('success', 'Mise à jour réussie!');
    }

    public function destroy(Etudiant $etudiant) {
        $etudiant->delete();
        return redirect()->route('etudiant.index')->with('success', 'Étudiant supprimé.');
    }
}
