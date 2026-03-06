<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificat extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_certificat';

    protected $fillable = [
        'id_etudiant',
        'type',
        'date_demande',
        'statut',
    ];

    // relation inverse : chaque certificat appartient a un etudiant
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'id_etudiant');
    }
}
