@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html>
<head>
    <title>Fournisseurs</title>
</head>
<body>
    
<h1>Liste des fournisseurs</h1>

<ul>
    @foreach($fournisseurs as $fournisseur)

        <li>{{ $fournisseur->nom }}</li>

        <a href="{{ route('fournisseurs.edit', $fournisseur->id) }}"> Modifier </a>

        <form action="{{ route('fournisseurs.destroy', $fournisseur->id) }}" method="POST">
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