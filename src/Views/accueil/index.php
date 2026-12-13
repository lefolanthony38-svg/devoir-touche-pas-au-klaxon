<?php require __DIR__ . '/../partials/header.php'; ?>
<?php echo '<h1>Trajets disponibles</h1>'; ?>
<?php foreach (($trajets ?? []) as $trajet): ?>
    <p><?= htmlspecialchars($trajet['date_heure_depart']) ?> - <?= htmlspecialchars($trajet['ville_depart']) ?> → <?= htmlspecialchars($trajet['ville_arrivee']) ?></p>
    <?php if (isset($_SESSION['user'])): ?>
    <details>
        <summary>Détails</summary>
        <p>Conducteur : <?= htmlspecialchars($trajet['prenom'] . ' ' . $trajet['nom']) ?></p>
        <p>Téléphone : <?= htmlspecialchars($trajet['telephone']) ?></p>
        <p>Email : <?= htmlspecialchars($trajet['email']) ?></p>
        <p>Places : <?= $trajet['nb_places_dispo'] ?> / <?= $trajet['nb_places_total'] ?></p>
    </details>
<?php endif; ?>
<?php if (isset($_SESSION['user']) && $_SESSION['user']['id'] === $trajet['id_employe']): ?>
    <a href="/trajet/modifier/<?= $trajet['id_trajet'] ?>">Modifier</a>
        <form method="post" action="/trajet/supprimer/<?= $trajet['id_trajet'] ?>"
              onsubmit="return confirm('Supprimer ce trajet ?');">
            <button type="submit">Supprimer</button>
        </form>
    <?php endif; ?>
    <?php endforeach; ?>