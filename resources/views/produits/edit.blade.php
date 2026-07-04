@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Modifier un produit</h2>

    <form action="{{ route('produits.update', $produit->id) }}"
          method="POST">

        @csrf

        @method('PUT')

        <!-- Nom -->

        <div class="mb-3">

            <label class="form-label">
                Nom
            </label>

            <input type="text"
                   name="nom"
                   class="form-control"
                   value="{{ old('nom', $produit->nom) }}"
                   required>

        </div>

        <!-- Description -->

        <div class="mb-3">

            <label class="form-label">
                Description
            </label>

            <textarea name="description"
                      class="form-control"
                      rows="3"
                      required>{{ old('description', $produit->description) }}</textarea>

        </div>

        <!-- Quantité -->

        <div class="mb-3">

            <label class="form-label">
                Quantité en stock
            </label>

            <input type="number"
                   name="quantite_stock"
                   class="form-control"
                   value="{{ old('quantite_stock', $produit->quantite_stock) }}"
                   required>

        </div>

        <!-- Catégorie -->

        <div class="mb-3">

            <label class="form-label">
                Catégorie
            </label>

            <select name="categorie_id"
                    class="form-select"
                    required>

                @foreach($categories as $categorie)

                    <option value="{{ $categorie->id }}"
                        {{ $produit->categorie_id == $categorie->id ? 'selected' : '' }}>

                        {{ $categorie->nom }}

                    </option>

                @endforeach

            </select>

        </div>

        <!-- Fournisseur -->

        <div class="mb-3">

            <label class="form-label">
                Fournisseur
            </label>

            <select name="fournisseur_id"
                    class="form-select"
                    required>

                @foreach($fournisseurs as $fournisseur)

                    <option value="{{ $fournisseur->id }}"
                        {{ $produit->fournisseur_id == $fournisseur->id ? 'selected' : '' }}>

                        {{ $fournisseur->nom }}

                    </option>

                @endforeach

            </select>

        </div>

        <button type="submit"
                class="btn btn-success">

            Modifier

        </button>

        <a href="{{ route('produits.index') }}"
           class="btn btn-secondary">

            Retour

        </a>

    </form>

</div>

@endsection