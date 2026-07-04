<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $vente_id
 * @property int $produit_id
 * @property int $quantite
 * @property float $prix_total
 */
#[Fillable([
    'vente_id',
    'produit_id',
    'quantite',
    'prix_total'
])]
class DetailVente extends Model
{
    use HasFactory;

    /**
     * Un détail appartient à une vente.
     */
    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }

    /**
     * Un détail concerne un produit.
     */
    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}