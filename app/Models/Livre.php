<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Livre extends Model
{
    protected $table = 'LIVRE';
    protected $primaryKey = 'id_livre';
    public $timestamps = false;

    protected $fillable = [
        'titre',
        'resume',
        'langue',
        'annee_publication',
        'format',
        'fichier_url',
        'date_ajout',
    ];

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'CLASSER', 'id_livre', 'id_genre');
    }

    public function auteurs(): BelongsToMany
    {
        return $this->belongsToMany(Auteur::class, 'ECRIRE', 'id_livre', 'id_auteur');

        }

        public function livreImporte()
{
    return $this->hasOne(LivreImporte::class, 'id_livre', 'id_livre');
}

public function livreDepose()
{
    return $this->hasOne(LivreDepose::class, 'id_livre', 'id_livre');
}


        }
