<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Genre extends Model
{
    protected $table = 'GENRE';
    protected $primaryKey = 'id_genre';
    public $timestamps = false;

    protected $fillable = ['libelle'];

    public function livres(): BelongsToMany
    {
        return $this->belongsToMany(Livre::class, 'CLASSER', 'id_genre', 'id_livre');
    }

    public function scopeVisibles(Builder $query): Builder
    {
        return $query->whereHas('livres', function (Builder $q) {
            $q->where(function (Builder $sub) {
                $sub->whereDoesntHave('livreDepose')
                    ->orWhereHas('livreDepose', function (Builder $dep) {
                        $dep->where('statut_depot', 'accepte');
                    });
            });
        });
    }
}