<?php

namespace App\Http\Controllers;

use App\Models\AnnonceEmploi;
use Illuminate\Http\Request;

class AnnonceEmploiController extends Controller
{
    public function index()
    {
        $annonces = AnnonceEmploi::all();
        return view('annonces_index', compact('annonces'));
    }

    public function show($id)
    {
        $annonce = AnnonceEmploi::findOrFail($id);
        return view('annonces_show', compact('annonce'));
    }

    public function create()
    {
        return view('annonces_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required',
            'description' => 'required',
            'filiere' => 'required',
        ]);

        AnnonceEmploi::create($request->all());
        return redirect()->route('lists_index')->with('success', 'Annonce emploi created successfully.');
    }

    public function edit($id)
    {
        $annonce = AnnonceEmploi::findOrFail($id);
        return view('annonces.edit', compact('annonce'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titre' => 'required',
            'description' => 'required',
            'filiere' => 'required',
        ]);

        $annonce = AnnonceEmploi::findOrFail($id);
        $annonce->update($request->all());

        return redirect()->route('lists_index')
            ->with('success', 'Annonce emploi updated successfully');
    }

    public function destroy($id)
    {
        $annonce = AnnonceEmploi::findOrFail($id);
        $annonce->delete();

        return redirect()->route('lists_index')
            ->with('success', 'Annonce emploi deleted successfully');
    }
}
