<?php require __DIR__ . '/../partials/header.php'; ?>
<?php echo '<h1>Trajets disponibles</h1>'; ?>
<?php foreach (($trajets ?? []) as $trajet): ?>
    <p><?= htmlspecialchars($trajet['date_heure_depart']) ?> - <?= htmlspecialchars($trajet['ville_depart']) ?> → <?= htmlspecialchars($trajet['ville_arrivee']) ?></p>
<?php endforeach; ?>