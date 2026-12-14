<?php require __DIR__ . '/../partials/header.php'; ?>
<h1>Tous les trajets</h1>

<table class="table table-striped table-hover bg-white">
    <tr>
        <th>Départ</th>
        <th>Arrivée</th>
        <th>Date</th>
        <th>Places</th>
        <th>Conducteur</th>
        <th></th>
    </tr>
    <?php foreach ($trajets as $trajet): ?>

        <tr>
            <td><?= htmlspecialchars($trajet['ville_depart']) ?></td>
            <td><?= htmlspecialchars($trajet['ville_arrivee']) ?></td>
            <td><?= htmlspecialchars($trajet['date_heure_depart']) ?></td>
            <td><?= $trajet['nb_places_dispo'] ?> / <?= $trajet['nb_places_total'] ?></td>
            <td><?= htmlspecialchars($trajet['prenom'] . ' ' . $trajet['nom']) ?></td>
            <td>
                <form method="post" action="/admin/trajets/supprimer/<?= $trajet['id_trajet'] ?>"
                    onsubmit="return confirm('Supprimer ce trajet ?');">
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../partials/footer.php'; ?>