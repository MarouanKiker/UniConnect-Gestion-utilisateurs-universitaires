<?php

namespace App\Http\Controllers;

use App\Models\Administrateur;
use Illuminate\Http\Request;

class AdministrateurController extends Controller
{
    public function index()
    {
        $administrateurs = Administrateur::all();
        return view('administrateurs_index', compact('administrateurs'));
    }

    public function show($id)
    {
        $administrateur = Administrateur::findOrFail($id);
        return view('administrateurs_show', compact('administrateur'));
    }

    public function create()
    {
        return view('administrateurs_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:administrateurs',
            'motdepasse' => 'required',
        ]);

        Administrateur::create($request->all());

        return redirect()->route('lists_index')->with('success', 'Administrator created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:administrateurs,email,' . $id,
            'motdepasse' => 'required',
        ]);

        $administrateur = Administrateur::findOrFail($id);
        $administrateur->update($request->all());

        return redirect()->route('lists_index')
            ->with('success', 'Administrator updated successfully');
    }

    public function destroy($id)
    {
        $administrateur = Administrateur::findOrFail($id);
        $administrateur->delete();

        return redirect()->route('lists_index')
            ->with('success', 'Administrator deleted successfully');
    }
}