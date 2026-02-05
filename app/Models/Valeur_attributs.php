<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Valeur_attributs extends Model
{
    use HasFactory;
    public function valeur_attributs()
    {
        return $this->hasMany(Attribut::class, 'attribut_id');
    }


}
