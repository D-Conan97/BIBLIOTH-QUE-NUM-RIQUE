<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    protected $table = 'UTILISATEUR';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'mot_de_passe',
        'date_inscription',
    ];

    protected $hidden = [
        'mot_de_passe',
    ];

    // Indique à Laravel que le mot de passe est dans la colonne mot_de_passe
    public function getAuthPassword(): string
    {
        return $this->mot_de_passe;
    }

    // Héritage partiel (P) : UTILISATEUR -> ADMINISTRATEUR
  public function administrateur()
{
    return $this->hasOne(\App\Models\Administrateur::class, 'id_user', 'id_user');
}

public function isAdmin(): bool
{
    return $this->email === env('ADMIN_EMAIL') || $this->administrateur()->exists();
}

    // Association DEVENIR (0,1 - 0,1) : UTILISATEUR -> AUTEUR
    public function auteur(): HasOne
    {
        return $this->hasOne(Auteur::class, 'id_user', 'id_user');
    }

    // Association CHOISIR : genres sélectionnés par l'utilisateur
    public function genresChoisis(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'CHOISIR', 'id_user', 'id_genre');
    }
}