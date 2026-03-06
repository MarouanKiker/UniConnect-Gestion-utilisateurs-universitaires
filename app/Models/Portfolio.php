<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_portfolio';

    protected $fillable = [
        'id_etudiant',
        'titre',
        'description',
        'lien_project',
    ];

    // recuperer l'etudiant associe a ce portfolio
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'id_etudiant');
    }
}
