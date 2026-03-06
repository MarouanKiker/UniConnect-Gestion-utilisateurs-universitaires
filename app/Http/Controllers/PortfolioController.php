<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        // eager loading pour recuperer l'etudiant avec chaque portfolio
        $portfolios = Portfolio::with('etudiant')->get();
        return view('portfolios_index', compact('portfolios'));
    }

    public function show($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        return view('portfolios_show', compact('portfolio'));
    }

    public function create()
    {
        // on a besoin de la liste des etudiants pour le dropdown du formulaire
        $etudiants = Etudiant::all();
        return view('portfolios_create', compact('etudiants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_etudiant' => 'required|exists:etudiants,id_etudiant',
            'titre' => 'required',
            'description' => 'required',
            'lien_project' => 'required',
        ]);

        Portfolio::create($request->all());

        return redirect()->route('lists_index')->with('success', 'Portfolio created successfully.');
    }

    public function edit($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        return view('portfolios.edit', compact('portfolio'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_etudiant' => 'required|exists:etudiants,id_etudiant',
            'titre' => 'required',
            'description' => 'required',
            'lien_project' => 'required',
        ]);

        $portfolio = Portfolio::findOrFail($id);
        $portfolio->update($request->all());

        return redirect()->route('lists_index')
            ->with('success', 'Portfolio updated successfully');
    }

    public function destroy($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $portfolio->delete();

        return redirect()->route('lists_index')
            ->with('success', 'Portfolio deleted successfully');
    }
}
