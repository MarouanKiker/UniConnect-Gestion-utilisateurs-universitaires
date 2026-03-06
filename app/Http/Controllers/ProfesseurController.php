<?php

namespace App\Http\Controllers;

use App\Models\Professeur;
use Illuminate\Http\Request;

class ProfesseurController extends Controller
{
    public function index()
    {
        $professeurs = Professeur::all();
        return view('professeurs_index', compact('professeurs'));
    }

    public function show($id)
    {
        $professeur = Professeur::findOrFail($id);
        return view('professeurs_show', compact('professeur'));
    }

    public function create()
    {
        return view('professeurs_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:professeurs',
            'motdepass' => 'required',
        ]);

        Professeur::create($request->all());

        return redirect()->route('lists_index')->with('success', 'Professor created successfully.');
    }

    public function edit($id)
    {
        $professeur = Professeur::findOrFail($id);
        return view('professeurs.edit', compact('professeur'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:professeurs,email,' . $id,
            'motdepass' => 'required',
        ]);

        $professeur = Professeur::findOrFail($id);
        $professeur->update($request->all());

        return redirect()->route('lists_index')
            ->with('success', 'Professor updated successfully');
    }

    public function destroy($id)
    {
        $professeur = Professeur::findOrFail($id);
        $professeur->delete();

        return redirect()->route('lists_index')
            ->with('success', 'Professor deleted successfully');
    }
}
