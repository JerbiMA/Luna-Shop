<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attribut extends Model
{
    protected $primaryKey = 'attribut_id';
    use HasFactory;
    protected $casts = ['unite' => 'array'];
    
    public function unite()
    {
        return $this->belongsTo(Unite::class, 'unite_id', 'unite_id');
    }
   
    public function valeur_attributs()
    {
        return $this->hasMany(Valeur_attributs::class, 'attribut_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Categorie::class, 'categories_attributs', 'attribut_id', 'categorie_id');
    }

}

