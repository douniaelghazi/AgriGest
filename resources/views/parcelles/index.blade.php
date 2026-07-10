<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des parcelles</title>
</head>
<body>

    <h1>Liste des parcelles</h1>

    <a href="{{ route('parcelles.create') }}">Ajouter une parcelle</a>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Culture</th>
                <th>Superficie</th>
                <th>Date de plantation</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($parcelles as $parcelle)
                <tr>
                    <td>{{ $parcelle->id }}</td>
                    <td>{{ $parcelle->nom }}</td>
                    <td>{{ $parcelle->culture }}</td>
                    <td>{{ $parcelle->superficie }}</td>
                    <td>{{ $parcelle->date_plantation }}</td>
                    <td>{{ $parcelle->statut }}</td>
                    <td>
                        <a href="{{ route('parcelles.show', $parcelle->id) }}">Voir</a> |
                        <a href="{{ route('parcelles.edit', $parcelle->id) }}">Modifier</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>