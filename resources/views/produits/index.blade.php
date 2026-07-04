
@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Liste des produits</h2>

    <a href="{{ route('produits.create') }}" class="btn btn-primary mb-3">
        Ajouter un produit
    </a>

    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Quantité en stock</th>

                <!-- Pour le moment on affiche uniquement les IDs -->
                <th>Catégorie</th>
                <th>Fournisseur</th>

                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @foreach($produits as $produit)

            <tr>

                <td>{{ $produit->id }}</td>

                <td>{{ $produit->nom }}</td>

                <td>{{ $produit->description }}</td>

                <td>{{ $produit->quantite_stock }}</td>

                <!-- Pour l'instant on affiche les clés étrangères et ? c'est pour gérer le cas où la relation n'existe pas -->
                <td>{{ $produit->categorie?->nom }}</td>

                <td>{{ $produit->fournisseur?->nom }}</td>

                <td>

                    <a href="{{ route('produits.edit', $produit->id) }}"
                       class="btn btn-warning btn-sm">
                        Modifier
                    </a>

                    <form action="{{ route('produits.destroy', $produit->id) }}"
                          method="POST"
                          style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?')">
                            Supprimer
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection