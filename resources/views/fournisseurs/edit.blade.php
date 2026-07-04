<!DOCTYPE html>
<html>
<head>
    <title>Modifier un fournisseur</title>
</head>
<body>

    <h1>Modifier un fournisseur</h1>

    <form action="{{ route('fournisseurs.update', $fournisseur->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Nom</label><br>
        <input
            type="text"
            name="nom"
            value="{{ $fournisseur->nom }}"
        >

        <br><br>

        <label>Téléphone</label><br>
        <input
            type="text"
            name="telephone"
            value="{{ $fournisseur->telephone }}"
        >

        <br><br>

        <label>Email</label><br>
        <input
            type="email"
            name="email"
            value="{{ $fournisseur->email }}"
        >

        <br><br>

        <label>Adresse</label><br>
        <input
            type="text"
            name="adresse"
            value="{{ $fournisseur->adresse }}"
        >

        <br><br>

        <button type="submit">
            Modifier
        </button>

    </form>

</body>
</html>