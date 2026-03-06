<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;

    // on utilise id_etudiant au lieu de 'id' par defaut
    protected $primaryKey = 'id_etudiant';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'motdepasse',
        'photosdeprofil',
    ];

    // un etudiant peut demander plusieurs certificats
    public function certificats()
    {
        return $this->hasMany(Certificat::class, 'id_etudiant');
    }

    // un etudiant peut avoir plusieurs projets dans son portfolio
    public function portfolios()
    {
        return $this->hasMany(Portfolio::class, 'id_etudiant');
    }
}
