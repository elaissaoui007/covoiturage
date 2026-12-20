<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Covoiturage')</title>
</head>
<body>
    <nav>
        <a href="{{ route('trajets.index') }}">Liste des trajets</a>
        <a href="{{ route('trajets.create') }}">Nouveau trajet</a>
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>
