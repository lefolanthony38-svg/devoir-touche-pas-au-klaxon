<?php require __DIR__ . '/../partials/header.php'; ?>
<h1>Connexion</h1>
<div class="col-md-6">
    <form method="POST" action="/connexion">
        <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe:</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>