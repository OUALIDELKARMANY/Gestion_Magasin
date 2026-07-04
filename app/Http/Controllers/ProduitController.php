<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Fournisseur;
use Illuminate\Http\Request;

class ProduitController extends Controller
{




    

public function index()
    {
    $produits = Produit::with('categorie', 'fournisseur')->get();
    // la partie with c'est recuperer aussi les relations avec les categories et les fournisseurs pour chaque produit
    return view('produits.index', compact('produits'));
    }


    public function create()
    {
    // Récupérer toutes les catégories
    $categories = Categorie::all();

    // Récupérer tous les fournisseurs
    $fournisseurs = Fournisseur::all();

    // Afficher la page create en envoyant les catégories et les fournisseurs
    return view('produits.create', compact('categories', 'fournisseurs'));
    }

    
    public function store(Request $request)
    {
    // Vérifier que les données envoyées sont valides
    $request->validate([
        'nom' => 'required|max:255',
        'description' => 'required',
        'quantite_stock' => 'required|integer|min:0',

        // Vérifier que la catégorie choisie existe dans la table categories
        'categorie_id' => 'required|exists:categories,id',

        // Vérifier que le fournisseur choisi existe dans la table fournisseurs
        'fournisseur_id' => 'required|exists:fournisseurs,id',
    ]);

    // Créer un nouveau produit dans la base de données
    Produit::create([
        'nom' => $request->nom,
        'description' => $request->description,
        'quantite_stock' => $request->quantite_stock,
        'categorie_id' => $request->categorie_id,
        'fournisseur_id' => $request->fournisseur_id,
    ]);

    // Retourner vers la liste des produits avec un message de succès
    return redirect()->route('produits.index')
                     ->with('success', 'Produit ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    
    public function edit(string $id)
    {
    // Récupérer le produit à modifier
    $produit = Produit::findOrFail($id);

    // Récupérer toutes les catégories
    $categories = Categorie::all();

    // Récupérer tous les fournisseurs
    $fournisseurs = Fournisseur::all();

    // Envoyer toutes les données à la vue
    return view(
        'produits.edit',
        compact('produit', 'categories', 'fournisseurs')
    );
    }

    
    public function update(Request $request, string $id)
    {
    // Vérifier que les données envoyées sont valides
    $request->validate([
        'nom' => 'required|max:255',
        'description' => 'required',
        'quantite_stock' => 'required|integer|min:0',

        // Vérifier que la catégorie existe
        'categorie_id' => 'required|exists:categories,id',

        // Vérifier que le fournisseur existe
        'fournisseur_id' => 'required|exists:fournisseurs,id',
    ]);

    // Rechercher le produit à modifier
    $produit = Produit::findOrFail($id);

    // Mettre à jour les informations du produit
    $produit->update([
        'nom' => $request->nom,
        'description' => $request->description,
        'quantite_stock' => $request->quantite_stock,
        'categorie_id' => $request->categorie_id,
        'fournisseur_id' => $request->fournisseur_id,
    ]);

    // Retourner vers la liste des produits
    return redirect()->route('produits.index')
                     ->with('success', 'Produit modifié avec succès.');
    }

    

    public function destroy(string $id)
    {
    // Rechercher le produit
    $produit = Produit::findOrFail($id);

    // Supprimer le produit
    $produit->delete();

    // Retourner vers la liste
    return redirect()->route('produits.index')
                     ->with('success', 'Produit supprimé avec succès.');
    }   


}
