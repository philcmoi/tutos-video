<?php
// Protection : accès direct interdit
if (!defined('BASE_URL')) {
    http_response_code(403);
    exit('Accès direct interdit.');
}

$error = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion admin — Tutos Vidéo</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|jetbrains-mono:400,500,600" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(ASSETS_URL) ?>/css/style.css">
</head>
<body>
<main class="container">
    <div class="login-box" style="position: relative;">
        <a class="btn-back-home" href="<?= e(BASE_URL) ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true">
                <line x1="19" y1="12" x2="5" y2="12"/>
                <polyline points="12 19 5 12 12 5"/>
            </svg>
            Retour à l'accueil
        </a>

        <h1 style="margin-top: var(--space-6);">Connexion</h1>

        <?php if ($error): ?>
            <div class="alert alert--danger">Identifiants incorrects.</div>
        <?php endif; ?>

        <form method="post" action="<?= e(BASE_URL) ?>/admin/login" class="login-form">
            <div class="form-group">
                <label for="username">Utilisateur</label>
                <input type="text" id="username" name="username" class="form-control" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn--primary" style="width: 100%;">Se connecter</button>
        </form>
    </div>
</main>
</body>
</html>