<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Critere extends Model
{
    protected $table = 'CRITERE';
    protected $primaryKey = 'id_critere';
    public $timestamps = false;

    protected $fillable = [
        'type_critere',
        'libelle',
    ];
}