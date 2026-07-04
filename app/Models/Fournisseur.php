<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nom',
    'telephone',
    'email',
    'adresse'
])]
class Fournisseur extends Model
{
    use HasFactory;

    /**
     * Un fournisseur possède plusieurs produits.
     */
    public function produits()
    {
        return $this->has_many(Produit::class);
    }
}