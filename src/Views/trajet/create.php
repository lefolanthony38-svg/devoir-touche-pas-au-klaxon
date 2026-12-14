<?php require __DIR__ . '/../partials/header.php'; ?>
<h1>Proposer un trajet</h1>
<form method="POST" action="/trajet/creer">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Nom</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user']['nom']) ?>" readonly>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Prénom</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user']['prenom']) ?>" readonly>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Email</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user']['email']) ?>" readonly>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Téléphone</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user']['telephone']) ?>" readonly>
        </div>
    </div>
    <div class="mb-3">
        <label for="id_agence_depart" class="form-label">Départ :</label>
        <select id="id_agence_depart" name="id_agence_depart" class="form-select" required>
            <?php foreach ($agences as $agence): ?>
                <option value="<?= $agence['id_agence'] ?>"><?= htmlspecialchars($agence['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="id_agence_arrivee" class="form-label">Arrivée :</label>
        <select id="id_agence_arrivee" name="id_agence_arrivee" class="form-select" required>
            <?php foreach ($agences as $agence): ?>
                <option value="<?= $agence['id_agence'] ?>"><?= htmlspecialchars($agence['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="date_heure_depart" class="form-label">Date et heure de départ :</label>
        <input type="datetime-local" id="date_heure_depart" name="date_heure_depart" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="date_heure_arrivee" class="form-label">Date et heure d'arrivée :</label>
        <input type="datetime-local" id="date_heure_arrivee" name="date_heure_arrivee" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="nb_places_total" class="form-label">Nombre de places :</label>
        <input type="number" id="nb_places_total" name="nb_places_total" class="form-control" min="1" required>
    </div>

    <button type="submit" class="btn btn-primary">Créer le trajet</button>
</form>
<?php require __DIR__ . '/../partials/footer.php'; ?>