<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affaire extends Model
{
    // Ila table f database smitha 'affaires' rah Laravel ghadi y-fhamha automatique
    protected $fillable = ['code', 'nom']; 
}