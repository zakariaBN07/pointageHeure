<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pointage extends Model
{
    protected $fillable = [
        'ingenieur_name',
        'type_ingenieur',
        'specialite_be',
        'affaire_id',
        'heures',
        'date_pointage' // <--- Hna
    ];

    // Ila 3ndek Model smito Affaire, t9der t-communiqer m3ah hna bach tjib l-code
    public function affaire()
    {
        return $this->belongsTo(Affaire::class, 'affaire_id');
    }
}