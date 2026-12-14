<?php require __DIR__ . '/../partials/header.php'; ?>
<h1>Utilisateurs</h1>

<table class="table table-striped table-hover bg-white">
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Téléphone</th>
        <th>Admin</th>
    </tr>
    <?php foreach ($employes as $employe): ?>

        <tr>
            <td><?= htmlspecialchars($employe['nom']) ?></td>
            <td><?= htmlspecialchars($employe['prenom']) ?></td>
            <td><?= htmlspecialchars($employe['email']) ?></td>
            <td><?= htmlspecialchars($employe['telephone']) ?></td>
            <td><?= $employe['admin'] ? 'Oui' : 'Non' ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../partials/footer.php'; ?>