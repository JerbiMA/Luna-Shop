<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Categorie extends Model
{
    use HasFactory;
    protected $primaryKey = 'categorie_id';

    protected $fillable = [
        'name',
        'parent_id',
        'level',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }

    public function parent()
    {
        return $this->belongsTo(Categorie::class, 'parent_id');
    }

   
    public function children()
    {
        return $this->hasMany(Categorie::class, 'parent_id', 'categorie_id');
    }

    public function attributs()
    {
        return $this->belongsToMany(Attribut::class, 'categories_attributs', 'categorie_id', 'attribut_id');
    }

    public function uploads()
    {
        return $this->hasMany(Upload::class, 'categorie_id', 'categorie_id');
    }

    
}