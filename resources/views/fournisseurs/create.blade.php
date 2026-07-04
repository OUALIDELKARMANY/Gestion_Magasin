<form action="{{ route('fournisseurs.store') }}" method="POST"> // Quand ce formulaire est envoyé, envoie les données vers la route fournisseurs.store
    @csrf

    <label>Nom</label>
    <input type="text" name="nom">

    <label> Téléphone</label>
    <input type="text" name="telephone">

    <label>Email</label>
    <input type="email" name="email">

    <label>Adresse</label>
    <textarea name="adresse"></textarea>

    <button type="submit">Enregistrer</button>  //submit signifie : "Envoie le formulaire."
</form>