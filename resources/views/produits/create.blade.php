@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Ajouter un produit</h2>

    <form action="{{ route('produits.store') }}" method="POST">

        @csrf

        <!-- Nom -->

        <div class="mb-3">
            <label class="form-label">Nom</label>

            <input type="text"
                   name="nom"
                   class="form-control"
                   value="{{ old('nom') }}"
                   required>
        </div>

        <!-- Description -->

        <div class="mb-3">
            <label class="form-label">Description</label>

            <textarea name="description"
                      class="form-control"
                      rows="3">{{ old('description') }}</textarea>
        </div>

        <!-- Quantité -->

        <div class="mb-3">
            <label class="form-label">Quantité en stock</label>

            <input type="number"
                   name="quantite_stock"
                   class="form-control"
                   value="{{ old('quantite_stock') }}"
                   required>
        </div>

        <!-- ========================= -->
        <!-- Catégorie (clé étrangère) -->
        <!-- ========================= -->

        <div class="mb-3">

            <label class="form-label">
                Catégorie
            </label>

            <select name="categorie_id"
                    class="form-select"
                    required>

                <option value="">
                    -- Choisir une catégorie --
                </option>

                @foreach($categories as $categorie)

                    <option value="{{ $categorie->id }}">

                        {{ $categorie->nom }}

                    </option>

                @endforeach

            </select>

        </div>

        <!-- =========================== -->
        <!-- Fournisseur (clé étrangère) -->
        <!-- =========================== -->

        <div class="mb-3">

            <label class="form-label">
                Fournisseur
            </label>

            <select name="fournisseur_id"
                    class="form-select"
                    required>

                <option value="">
                    -- Choisir un fournisseur --
                </option>

                @foreach($fournisseurs as $fournisseur)

                    <option value="{{ $fournisseur->id }}">

                        {{ $fournisseur->nom }}

                    </option>

                @endforeach

            </select>

        </div>

        <button type="submit"
                class="btn btn-success">

            Enregistrer

        </button>

        <a href="{{ route('produits.index') }}"
           class="btn btn-secondary">

            Retour

        </a>

    </form>

</div>

@endsection