<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Variation extends Model
{
    use HasFactory;

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'produit_id', 'id_produit');
    }

    public function attribut()
    {
        return $this->belongsTo(Attribut::class, 'attribut_id');
    }
}
