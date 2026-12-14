<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Touche pas au klaxon</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <?php $estAdmin = isset($_SESSION['user']) && $_SESSION['user']['admin']; ?>
                <a class="navbar-brand" href="<?= $estAdmin ? '/admin' : '/' ?>">Touche pas au klaxon</a>
                <div class="d-flex align-items-center gap-2">
                    <?php if ($estAdmin): ?>
                        <a class="nav-link text-white" href="/admin/utilisateurs">Utilisateurs</a>
                        <a class="nav-link text-white" href="/admin/agences">Agences</a>
                        <a class="nav-link text-white" href="/admin/trajets">Trajets</a>
                        <a class="btn btn-outline-light btn-sm" href="/deconnexion">Déconnexion</a>
                    <?php elseif (isset($_SESSION['user'])): ?>
                        <a class="btn btn-primary btn-sm" href="/trajet/creer">Proposer un trajet</a>
                        <span class="navbar-text text-white">
                            <?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?>
                        </span>
                        <a class="btn btn-outline-light btn-sm" href="/deconnexion">Déconnexion</a>
                    <?php else: ?>
                        <a class="btn btn-outline-light btn-sm" href="/connexion">Connexion</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-4">

        <?php if (isset($_SESSION['flash'])): ?>
            <div class="alert alert-info"><?= htmlspecialchars($_SESSION['flash']) ?></div>
            <?php unset($_SESSION['flash']); ?>

        <?php endif; ?>