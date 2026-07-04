<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nom',
    'description',
    'quantite_stock',
    'categorie_id',
    'fournisseur_id'
])]
class Produit extends Model
{
    use HasFactory;

    /**
     * Une catégorie possède plusieurs produits.
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    // Un produit appartient à un fournisseur
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }
}