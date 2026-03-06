<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nom_produit',
        'slug',
        'prix',
        'ancien_prix',
        'detail',
        'categorie',
        'producteur',
        'stock',
        'image',
        'reaction_count',
        'rating',
        'status'
    ];

    public function reactions()
    {
        return $this->hasMany(ProductReaction::class);
    }
}
