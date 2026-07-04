<form action="{{ route('categories.store') }}" method="POST"> // Quand ce formulaire est envoyé, envoie les données vers la route categories.store
    @csrf

    <label>Nom</label>
    <input type="text" name="nom">

    <label>Description</label>
    <textarea name="description"></textarea>

    <button type="submit">Enregistrer</button>  //submit signifie : "Envoie le formulaire."
</form>