<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LivreImporte extends Model
{
    protected $table = 'LIVRE_IMPORTE';
    protected $primaryKey = 'id_livre';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_livre',
        'id_archive',
        'url_source',
        'date_import',
    ];

    public function livre(): BelongsTo
    {
        return $this->belongsTo(Livre::class, 'id_livre', 'id_livre');
    }
}