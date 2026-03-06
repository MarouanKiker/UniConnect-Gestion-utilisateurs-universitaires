<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnonceEmploi extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_annonce';

    protected $fillable = [
        'titre',
        'description',
        'filiere',
    ];
}
