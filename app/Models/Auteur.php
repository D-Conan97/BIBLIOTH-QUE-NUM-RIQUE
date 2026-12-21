<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Auteur extends Model
{
    protected $table = 'AUTEUR';
    protected $primaryKey = 'id_auteur';
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'id_user',
    ];

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function livres(): BelongsToMany
    {
        return $this->belongsToMany(Livre::class, 'ECRIRE', 'id_auteur', 'id_livre');
    }
}