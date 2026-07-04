<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Gestion du magasin</title>

    <!-- Bootstrap CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand"
           href="/">Magasin</a>

        <div>

            <a class="btn btn-outline-light me-2"
               href="{{ route('categories.index') }}">
                Catégories
            </a>

            <a class="btn btn-outline-light me-2"
               href="{{ route('fournisseurs.index') }}">
                Fournisseurs
            </a>

            <a class="btn btn-outline-light"
               href="{{ route('produits.index') }}">
                Produits
            </a>

        </div>

    </div>

</nav>

<!-- =============== CONTENU =============== -->

<div class="container mt-4">

    @yield('content')

</div>

<!-- =============== FOOTER =============== -->

<footer class="bg-dark text-white text-center p-3 mt-5">

    Gestion du magasin © 2026

</footer>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>