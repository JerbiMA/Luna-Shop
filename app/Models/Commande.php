<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    public function details_commandes()
    {
        return $this->hasMany(Details_commandes::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
