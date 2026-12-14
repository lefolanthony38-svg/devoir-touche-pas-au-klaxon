<?php require __DIR__ . '/../partials/header.php'; ?>

<h1 class="mb-4">Trajets disponibles</h1>

<table class="table table-striped table-hover align-middle bg-white">
    <thead class="table-dark">
        <tr>
            <th>Départ</th>
            <th>Date de départ</th>
            <th>Arrivée</th>
            <th>Date d'arrivée</th>
            <th>Places</th>
            <?php if (isset($_SESSION['user'])): ?>
                <th></th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach (($trajets ?? []) as $trajet): ?>
            <tr>
                <td><?= htmlspecialchars($trajet['ville_depart']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($trajet['date_heure_depart'])) ?></td>
                <td><?= htmlspecialchars($trajet['ville_arrivee']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($trajet['date_heure_arrivee'])) ?></td>
                <td><?= $trajet['nb_places_dispo'] ?></td>

                <?php if (isset($_SESSION['user'])): ?>
                    <td class="text-end">
                        <!-- Bouton qui ouvre la modale de CE trajet -->
                        <button type="button" class="btn btn-primary btn-sm"
                            data-bs-toggle="modal" data-bs-target="#modal-<?= $trajet['id_trajet'] ?>">
                            Détails
                        </button>

                        <?php if ($_SESSION['user']['id'] === $trajet['id_employe']): ?>
                            <a class="btn btn-outline-primary btn-sm" href="/trajet/modifier/<?= $trajet['id_trajet'] ?>">Modifier</a>
                            <form method="post" action="/trajet/supprimer/<?= $trajet['id_trajet'] ?>" class="d-inline"
                                onsubmit="return confirm('Supprimer ce trajet ?');">
                                <button type="submit" class="btn btn-outline-danger btn-sm">Supprimer</button>
                            </form>
                        <?php endif; ?>

                        <!-- La modale (cachée tant qu'on ne clique pas) -->
                        <div class="modal fade text-start" id="modal-<?= $trajet['id_trajet'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <?= htmlspecialchars($trajet['ville_depart']) ?> → <?= htmlspecialchars($trajet['ville_arrivee']) ?>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Conducteur : <?= htmlspecialchars($trajet['prenom'] . ' ' . $trajet['nom']) ?></p>
                                        <p>Téléphone : <?= htmlspecialchars($trajet['telephone']) ?></p>
                                        <p>Email : <?= htmlspecialchars($trajet['email']) ?></p>
                                        <p>Places : <?= $trajet['nb_places_dispo'] ?> / <?= $trajet['nb_places_total'] ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../partials/footer.php'; ?>