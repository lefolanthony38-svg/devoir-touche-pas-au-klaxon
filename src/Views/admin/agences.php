<?php require __DIR__ . '/../partials/header.php'; ?>
<h1>Agences</h1>

<ul>
    <?php foreach ($agences as $agence): ?>
        <li>
            <form method="post" action="/admin/agences/modifier/<?= $agence['id_agence'] ?>">
                <input type="text" name="nom" value="<?= htmlspecialchars($agence['nom']) ?>" required>
                <button type="submit">Renommer</button>
            </form>
            <form method="post" action="/admin/agences/supprimer/<?= $agence['id_agence'] ?>"
                  onsubmit="return confirm('Supprimer cette agence ?');">
                <button type="submit">Supprimer</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>

<h2>Ajouter une agence</h2>
<form method="post" action="/admin/agences">
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" required>
    <button type="submit">Créer</button>
</form>