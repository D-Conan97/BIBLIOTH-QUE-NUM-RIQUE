<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LivreDepose extends Model
{
    protected $table = 'LIVRE_DEPOSE';
    protected $primaryKey = 'id_livre';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_livre',
        'date_depot',
        'statut_depot',
        'id_deposant',
        'id_moderateur',
        'date_decision',
        'motif_refus',
        'cover_url',
    ];

    public function livre(): BelongsTo
    {
        return $this->belongsTo(Livre::class, 'id_livre', 'id_livre');
    }

    public function deposant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_deposant', 'id_user');
    }

    public function moderateur(): BelongsTo
    {
        return $this->belongsTo(Administrateur::class, 'id_moderateur', 'id_user');
    }
}