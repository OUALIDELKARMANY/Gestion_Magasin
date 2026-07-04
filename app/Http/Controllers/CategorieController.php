<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;

class CategorieController extends Controller
{
    // La méthode index() sert à : afficher la liste de toutes les catégories
    public function index()
    {
        $categories = Categorie::all(); // recupérer toutes les catégories de la base de données
        return view('categories.index', compact('categories'));
        // afficher la blade categories/index.blade.php qui est comme une page web et lui passer la variable $categories
    }

    
    public function create()
    {
        return view('categories.create'); // afficher la blade categories/create.blade.php qui est comme une page web
    }

    // Recevoir les données envoyées par le formulaire et les enregistrer dans la base de données. 
    public function store(Request $request)
    {
    $request->validate([
        'nom' => 'required|max:255',
        'description' => 'nullable',
    ]);

    Categorie::create([
        'nom' => $request->nom,
        'description' => $request->description,
    ]);

    return redirect()->route('categories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    $categorie = Categorie::findOrFail($id);

    return view('categories.edit', compact('categorie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $request->validate([
        'nom' => 'required|max:255',
        'description' => 'nullable',
    ]);

    $categorie = Categorie::findOrFail($id);

    $categorie->update([
        'nom' => $request->nom,
        'description' => $request->description,
    ]);

    return redirect()->route('categories.index')
                     ->with('success', 'Catégorie modifiée avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    $categorie = Categorie::findOrFail($id);

    $categorie->delete();

    return redirect()->route('categories.index')
                     ->with('success', 'Catégorie supprimée avec succès.');
    }
}
