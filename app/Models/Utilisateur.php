<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilisateur extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'email', 'password', 'email_verified_at',
        'civilite', 'nom', 'prenom', 'telephone', 'profession', 'entreprise',
        'secteur', 'poste', 'anciennete', 'revenu_mensuel', 'ville', 'quartier', 'logement',
        'type_vehicule', 'budget', 'delai_achat'
    ];
}
