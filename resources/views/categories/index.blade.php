@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html>
<head>
    <title>Catégories</title>
</head>
<body>

<h1>Liste des catégories</h1>

<ul>
    @foreach($categories as $categorie)

        <li>{{ $categorie->nom }}</li>

        <a href="{{ route('categories.edit', $categorie->id) }}"> Modifier </a>

        <form action="{{ route('categories.destroy', $categorie->id) }}" method="POST">
            @csrf
            @method('DELETE')

            <button type="submit">
                Supprimer
            </button>
        </form>

    @endforeach
</ul>

<a href="{{ route('fournisseurs.create') }}">
    Ajouter un fournisseur
</a>



</body>
</html>

@endsection