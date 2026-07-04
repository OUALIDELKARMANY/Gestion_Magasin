<!DOCTYPE html>
<html>
<head>
    <title>Modifier une catégorie</title>
</head>
<body>

    <h1>Modifier une catégorie</h1>

    <form action="{{ route('categories.update', $categorie->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Nom</label><br>
        <input
            type="text"
            name="nom"
            value="{{ $categorie->nom }}"
        >

        <br><br>

        <label>Description</label><br>

        <textarea name="description">{{ $categorie->description }}</textarea>

        <br><br>

        <button type="submit">
            Modifier
        </button>

    </form>

</body>
</html>