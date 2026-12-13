<?php require __DIR__ . '/../partials/header.php'; ?>
<h1>Agences</h1>

<ul>
    <?php foreach ($agences as $agence): ?>
        
        <li>
            <form method="post" action="/admin/agences/modifier/<?= $agence['id_agence'] ?>">
                <input type="text" name="nom" value="<?= htmlspecialchars($agence['nom']) ?>" required>
                <button type="submit" class="btn btn-primary">Renommer</button>
            </form>
            <form method="post" action="/admin/agences/supprimer/<?= $agence['id_agence'] ?>"
                  onsubmit="return confirm('Supprimer cette agence ?');">
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>

<h2>Ajouter une agence</h2>
<form method="post" action="/admin/agences">
    <div class="mb-3">
        <label for="nom" class="form-label">Nom :</label>
        <input type="text" id="nom" name="nom" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Créer</button>
</form>
<?php require __DIR__ . '/../partials/footer.php'; ?>