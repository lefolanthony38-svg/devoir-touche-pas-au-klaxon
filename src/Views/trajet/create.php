<?php require __DIR__ . '/../partials/header.php'; ?>
<h1>Proposer un trajet</h1>

<form method="POST" action="/trajet/creer">
    <label for="id_agence_depart">Départ :</label>
    <select id="id_agence_depart" name="id_agence_depart" required>
        <?php foreach ($agences as $agence): ?>
            <option value="<?= $agence['id_agence'] ?>"><?= htmlspecialchars($agence['nom']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="id_agence_arrivee">Arrivée :</label>
    <select id="id_agence_arrivee" name="id_agence_arrivee" required>
        <?php foreach ($agences as $agence): ?>
            <option value="<?= $agence['id_agence'] ?>"><?= htmlspecialchars($agence['nom']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="date_heure_depart">Date et heure de départ :</label>
    <input type="datetime-local" id="date_heure_depart" name="date_heure_depart" required>

    <label for="date_heure_arrivee">Date et heure d'arrivée :</label>
    <input type="datetime-local" id="date_heure_arrivee" name="date_heure_arrivee" required>

    <label for="nb_places_total">Nombre de places :</label>
    <input type="number" id="nb_places_total" name="nb_places_total" min="1" required>

    <button type="submit">Créer le trajet</button>
</form>