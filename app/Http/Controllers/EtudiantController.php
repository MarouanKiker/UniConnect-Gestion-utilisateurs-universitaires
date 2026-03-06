<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::all();
        return view('etudiants_index', compact('etudiants'));
    }

    public function show($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        return view('etudiants_show', compact('etudiant'));
    }

    public function create()
    {
        return view('etudiants_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email',
            'motdepasse' => 'required',
        ]);

        Etudiant::create($request->all());

        return redirect()->route('lists_index')->with('success', 'Etudiant created successfully.');
    }

    public function edit($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        return view('etudiants_edit', compact('etudiant'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            // on exclut l'etudiant actuel de la contrainte unique sur l'email
            'email' => 'required|email|unique:etudiants,email,' . $id,
            'motdepasse' => 'required',
        ]);

        $etudiant = Etudiant::findOrFail($id);
        $etudiant->update($request->all());

        return redirect()->route('lists_index')
            ->with('success', 'Student updated successfully');
    }

    public function destroy($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $etudiant->delete();

        return redirect()->route('lists_index')
            ->with('success', 'Student deleted successfully');
    }
}
