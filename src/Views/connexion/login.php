<?php require __DIR__ . '/../partials/header.php'; ?>
<h1>Connexion</h1>
<form method="POST" action="/connexion">
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
    <br>
    <label for="password">Mot de passe:</label>
    <input type="password" id="password" name="password" required>
    <br>
    <button type="submit">Se connecter</button>
</form>
