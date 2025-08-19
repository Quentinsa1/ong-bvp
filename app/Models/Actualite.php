<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actualite extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'contenu',
        'image',
        'categorie',
        'date_publication',
        'user_id',
    ];

    // Si tu veux que date_publication soit automatiquement converti en Carbon
    protected $casts = [
        'date_publication' => 'date',
    ];
}
