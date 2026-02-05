<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_produit';
    public function produits()
    {
        return $this->hasMany(Produit::class, 'cat_id', 'categorie_id');
    }
    
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_categorie', 'categorie_id');
    }
    
    
    public function variations()
    {
        return $this->hasMany(Variation::class, 'produit_id', 'id_produit');
    }

    // Check if the product has any variation where attribut_variatif is true
    public function hasAttributVariatif()
    {
        return $this->variations()->where('attribut_variatif', true)->exists();
    }

    public function attributVariations()
    {
        return $this->hasMany(Variation::class, 'parent_id', 'id_produit')
                    ->where('attribut_variatif', true);
    }

    public function uploads()
    {
        return $this->hasMany(Upload::class, 'produit_id', 'id_produit');
    }

    public function isOnDiscount() {
        $today = now();
        return $this->debut_remise != null && $this->fin_remise != null && $today->between($this->debut_remise, $this->fin_remise);
    }

    public function details_commandes()
    {
        return $this->hasMany(Details_commandes::class);
    }

    // Define the relationship with ValeurAttribut
    public function valeur_attributs()
    {
        return $this->hasMany(Valeur_attributs::class, 'id_produit');
    }

}
