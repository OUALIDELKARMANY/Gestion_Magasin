<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


#[Fillable([
    'user_id',
    'date_vente',
    'total'
])]
class Vente extends Model
{
    use HasFactory;

    /**
     * Une vente appartient à un utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Une vente possède plusieurs détails de vente.
     */
    public function detailVentes()
    {
        return $this->hasMany(DetailVente::class);
    }
}