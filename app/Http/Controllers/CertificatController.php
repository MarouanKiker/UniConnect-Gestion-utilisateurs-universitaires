<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Certificat;
use Illuminate\Http\Request;

class CertificatController extends Controller
{
    public function index()
    {
        // on charge la relation etudiant pour eviter le N+1 query
        $certificats = Certificat::with('etudiant')->get();
        return view('certificats_index', compact('certificats'));
    }

    public function show($id)
    {
        $certificat = Certificat::findOrFail($id);
        return view('certificats.show', compact('certificat'));
    }

    public function create()
    {
        // on recupere la liste des etudiants pour le select du formulaire
        $etudiants = Etudiant::all();
        return view('certificats_create', compact('etudiants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_etudiant' => 'required|exists:etudiants,id_etudiant',
            'type' => 'required',
            'date_demande' => 'required',
            'statut' => 'required',
        ]);

        Certificat::create($request->all());

        return redirect()->route('lists_index')
            ->with('success', 'Certificate created successfully.');
    }

    public function edit($id)
    {
        $certificat = Certificat::findOrFail($id);
        return view('certificats.edit', compact('certificat'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_etudiant' => 'required|exists:etudiants,id_etudiant',
            'type' => 'required',
            'date_demande' => 'required',
            'statut' => 'required',
        ]);

        $certificat = Certificat::findOrFail($id);
        $certificat->update($request->all());

        return redirect()->route('lists_index')
            ->with('success', 'Certificate updated successfully');
    }

    public function destroy($id)
    {
        $certificat = Certificat::findOrFail($id);
        $certificat->delete();

        return redirect()->route('lists_index')
            ->with('success', 'Certificate deleted successfully');
    }
}
