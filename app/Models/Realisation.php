<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Realisation extends Model
{
    use HasFactory;

    // Autoriser l'assignation de masse
    protected $fillable = [
        'titre',
        'description',
        'image',
        'type',
        'date',
        'user_id',
    ];

    // Si tu veux que 'date' soit automatiquement casté en date
    protected $casts = [
        'date' => 'date',
    ];

    // Relation avec l'utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
