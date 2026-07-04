<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fournisseur;

class FournisseurController extends Controller
{
    
    public function index()
    {
        $fournisseurs = Fournisseur::all(); // recupérer tous les fournisseurs de la base de données
        return view('fournisseurs.index', compact('fournisseurs'));
        // afficher la blade fournisseurs/index.blade.php qui est comme une page web et lui passer la variable $fournisseurs
    }


    public function create()
    {
        return view('fournisseurs.create'); // afficher la blade fournisseurs/create.blade.php qui est comme une page web
    }

    
    public function store(Request $request)
    {
    $request->validate([
        'nom' => 'required|max:255',
        'telephone' => 'required|max:20',
        'email' => 'required|email|max:255',
        'adresse' => 'required',
    ]);

    Fournisseur::create([
        'nom' => $request->nom,
        'telephone' => $request->telephone,
        'email' => $request->email,
        'adresse' => $request->adresse,
    ]);

    return redirect()->route('fournisseurs.index');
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
    $fournisseur = Fournisseur::findOrFail($id);

    return view('fournisseurs.edit', compact('fournisseur'));
    }

    
    
     public function update(Request $request, string $id)
    {
    $request->validate([
        'nom' => 'required|max:255',
        'telephone' => 'required|max:20',
        'email' => 'required|email|max:255',
        'adresse' => 'required',
    ]);

    $fournisseur = Fournisseur::findOrFail($id);

    $fournisseur->update([
        'nom' => $request->nom,
        'telephone' => $request->telephone,
        'email' => $request->email,
        'adresse' => $request->adresse,
    ]);

    return redirect()->route('fournisseurs.index')
                     ->with('success', 'Fournisseur modifié avec succès.');
    }

    
    
    public function destroy(string $id)
    {
    $fournisseur = Fournisseur::findOrFail($id);

    $fournisseur->delete();

    return redirect()->route('fournisseurs.index')
                     ->with('success', 'Fournisseur supprimé avec succès.');
    }
}
