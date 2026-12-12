<header>
    <a href="/">Touche pas au klaxon</a>

    <?php if (isset($_SESSION['user'])): ?>

        <?php if ($_SESSION['user']['admin']): ?>
            <a href="/admin">Tableau de bord</a>
        <?php endif; ?>

        <span>Bonjour <?= htmlspecialchars($_SESSION['user']['nom']) ?></span>
        <a href="/deconnexion">Déconnexion</a>

    <?php else: ?>

        <a href="/connexion">Connexion</a>

    <?php endif; ?>
</header>