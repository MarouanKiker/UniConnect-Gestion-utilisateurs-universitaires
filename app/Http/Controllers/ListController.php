<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\Etudiant;
use App\Models\Portfolio;
use App\Models\Certificat;
use App\Models\Professeur;
use App\Models\AnnonceEmploi;
use App\Models\Administrateur;

class ListController extends Controller
{
    // page principale du dashboard, on recupere toutes les donnees d'un coup
    public function lists_index()
    {
        $etudiants = Etudiant::all();
        $portfolios = Portfolio::with('etudiant')->get();
        $professeurs = Professeur::all();
        $certificats = Certificat::with('etudiant')->get();
        $annonces = AnnonceEmploi::all();
        $administrateurs = Administrateur::all();
        $cours = Cours::all();

        return view('lists_index', compact(
            'etudiants',
            'portfolios',
            'professeurs',
            'certificats',
            'annonces',
            'administrateurs',
            'cours'
        ));
    }
}
