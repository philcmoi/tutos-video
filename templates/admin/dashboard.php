<?php
// Protection : accès direct interdit
if (!defined('BASE_URL')) {
    http_response_code(403);
    exit('Accès direct interdit.');
}

/** @var array $videos */
$videos = $videos ?? [];
$csrf = $_SESSION['csrf'] ?? '';
$success = isset($_GET['success']);
$deleted = isset($_GET['deleted']);
$errorUrl = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard admin — Tutos Vidéo</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|jetbrains-mono:400,500,600" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(ASSETS_URL) ?>/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <a class="brand" href="<?= e(BASE_URL) ?>">
            <span class="brand-logo" aria-hidden="true"></span>
            <span class="brand-name">Tutos<span class="brand-accent">Vidéo</span></span>
        </a>
        <nav class="nav-main">
            <a href="<?= e(BASE_URL) ?>">Voir le site</a>
            <a href="<?= e(BASE_URL) ?>/admin/logout" class="nav-admin">Déconnexion</a>
        </nav>
    </div>
</header>

<main class="container" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    <a class="btn-back-home" href="<?= e(BASE_URL) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true">
            <line x1="19" y1="12" x2="5" y2="12"/>
            <polyline points="12 19 5 12 12 5"/>
        </svg>
        Retour à l'accueil
    </a>

    <h1 class="section-title" style="margin-top: var(--space-4);">Dashboard</h1>

    <?php if ($success): ?>
        <div class="alert alert--success">Vidéo ajoutée avec succès.</div>
    <?php endif; ?>
    <?php if ($deleted): ?>
        <div class="alert alert--success">Vidéo supprimée.</div>
    <?php endif; ?>
    <?php if ($errorUrl): ?>
        <div class="alert alert--danger">URL YouTube invalide.</div>
    <?php endif; ?>

    <section style="margin-bottom: var(--space-12);">
        <h2 class="section-title" style="font-size: 1.25rem;">Ajouter une vidéo</h2>
        <form method="post" action="<?= e(BASE_URL) ?>/admin/videos" class="admin-form">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <div class="form-group">
                <label for="youtube_url">URL YouTube *</label>
                <input type="url" id="youtube_url" name="youtube_url" class="form-control" required
                       placeholder="https://www.youtube.com/watch?v=...">
            </div>
            <div class="form-group">
                <label for="title">Titre *</label>
                <input type="text" id="title" name="title" class="form-control" required maxlength="255">
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="level">Niveau</label>
                <select id="level" name="level" class="form-control">
                    <option value="debutant">Débutant</option>
                    <option value="intermediaire">Intermédiaire</option>
                    <option value="avance">Avancé</option>
                </select>
            </div>
            <div class="form-group">
                <label for="tags">Tags (séparés par virgules)</label>
                <input type="text" id="tags" name="tags" class="form-control" placeholder="php, mysql, tutoriel">
            </div>
            <button type="submit" class="btn btn--primary" style="justify-self: start;">Ajouter</button>
        </form>
    </section>

    <section>
        <h2 class="section-title" style="font-size: 1.25rem;">Vidéos existantes (<?= count($videos) ?>)</h2>

        <?php if (empty($videos)): ?>
            <div class="empty-state">
                <h3>Aucune vidéo</h3>
                <p>Ajoutez votre première vidéo via le formulaire ci-dessus.</p>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>YouTube ID</th>
                            <th>Niveau</th>
                            <th>Vues</th>
                            <th>Publiée</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($videos as $v): ?>
                            <tr>
                                <td><?= (int)$v['id'] ?></td>
                                <td><?= e($v['title']) ?></td>
                                <td><?= e($v['youtube_id']) ?></td>
                                <td><span class="badge badge--<?= e($v['level']) ?>"><?= e(ucfirst($v['level'])) ?></span></td>
                                <td><?= (int)$v['views'] ?></td>
                                <td><?= !empty($v['published']) ? 'Oui' : 'Non' ?></td>
                                <td>
                                    <form method="post" action="<?= e(BASE_URL) ?>/admin/videos/<?= (int)$v['id'] ?>/delete"
                                          onsubmit="return confirm('Supprimer cette vidéo ?');" style="display:inline;">
                                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                        <button type="submit" class="btn btn--danger" style="min-height: 32px; padding: 4px 10px; font-size: 0.875rem;">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>