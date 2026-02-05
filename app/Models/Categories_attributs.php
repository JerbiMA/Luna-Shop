<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories_attributs extends Model
{
    use HasFactory;

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id', 'categorie_id');
    }
    
    public function attribut()
    {
        return $this->belongsTo(Attribut::class, 'attribut_id', 'attribut_id');
    }
}
