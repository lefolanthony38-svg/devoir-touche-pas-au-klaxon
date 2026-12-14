<?php require __DIR__ . '/../partials/header.php'; ?>
<h1>Modifier un trajet</h1>

<form method="POST" action="/trajet/modifier/<?= $trajet['id_trajet'] ?>">
    <div class="mb-3">
        <label for="id_agence_depart" class="form-label">Départ :</label>
        <select id="id_agence_depart" name="id_agence_depart" class="form-select" required>
            <?php foreach ($agences as $agence): ?>
                <option value="<?= $agence['id_agence'] ?>"
                    <?= $agence['id_agence'] === $trajet['id_agence_depart'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($agence['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="id_agence_arrivee" class="form-label">Arrivée :</label>
        <select id="id_agence_arrivee" name="id_agence_arrivee" class="form-select" required>
            <?php foreach ($agences as $agence): ?>
                <option value="<?= $agence['id_agence'] ?>"
                    <?= $agence['id_agence'] === $trajet['id_agence_arrivee'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($agence['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="date_heure_depart" class="form-label">Date et heure de départ :</label>
        <input type="datetime-local" id="date_heure_depart" name="date_heure_depart" class="form-control"
            value="<?= $trajet['date_heure_depart'] ?>" required>
    </div>

    <div class="mb-3">
        <label for="date_heure_arrivee" class="form-label">Date et heure d'arrivée :</label>
        <input type="datetime-local" id="date_heure_arrivee" name="date_heure_arrivee" class="form-control"
            value="<?= $trajet['date_heure_arrivee'] ?>" required>
    </div>

    <div class="mb-3">
        <label for="nb_places_total" class="form-label">Nombre de places :</label>
        <input type="number" id="nb_places_total" name="nb_places_total" class="form-control" min="1"
            value="<?= $trajet['nb_places_total'] ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Modifier le trajet</button>
</form>
<?php require __DIR__ . '/../partials/footer.php'; ?>