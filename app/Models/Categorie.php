<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nom',
    'description'
])]
class Categorie extends Model
{
    use HasFactory;

    /**
     * Une catégorie possède plusieurs produits.
     */
    public function produits()
    {
        return $this->hasMany(Produit::class);
    }
}