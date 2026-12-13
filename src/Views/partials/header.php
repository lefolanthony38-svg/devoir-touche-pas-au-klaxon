<header>
    <a href="/">Touche pas au klaxon</a>
    
        <?php if (isset($_SESSION['user'])): ?>
    <a href="/trajet/creer">Proposer un trajet</a>
        <?php if ($_SESSION['user']['admin']): ?>
            <a href="/admin">Tableau de bord</a>
        <?php endif; ?>

        <span>Bonjour <?= htmlspecialchars($_SESSION['user']['nom']) ?></span>
        <a href="/deconnexion">Déconnexion</a>

    <?php else: ?>

        <a href="/connexion">Connexion</a>

    <?php endif; ?>
</header>

<?php if (isset($_SESSION['flash'])): ?>
    <p><?= htmlspecialchars($_SESSION['flash']) ?></p>
    <?php unset($_SESSION['flash']); ?>
    
<?php endif; ?>