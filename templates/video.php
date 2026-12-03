<?php
// Protection : accès direct interdit
if (!defined('BASE_URL')) {
    http_response_code(403);
    exit('Accès direct interdit.');
}

/** @var array $video */
$title       = trim((string)($video['title'] ?? 'Tutoriel'));
$youtubeId   = trim((string)($video['youtube_id'] ?? ''));
$description = trim((string)($video['description'] ?? ''));
$level       = (string)($video['level'] ?? 'debutant');
$category    = trim((string)($video['category_name'] ?? ''));
$views       = (int)($video['views'] ?? 0);
$tagsRaw     = (string)($video['tags'] ?? '');
$createdAt   = (string)($video['created_at'] ?? '');
$tags = array_values(array_filter(array_map('trim', preg_split('/[,;]+/', $tagsRaw) ?: [])));
$levelLabels = ['debutant'=>'Débutant','intermediaire'=>'Intermédiaire','avance'=>'Avancé'];
$levelLabel = $levelLabels[$level] ?? ucfirst($level);
$metaDesc = $description !== '' ? mb_substr($description, 0, 155) : $title;
$dateLabel = '';
if ($createdAt !== '') {
    $ts = strtotime($createdAt);
    if ($ts) {
        $months = ['','janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
        $dateLabel = sprintf('%d %s %d', (int)date('j',$ts), $months[(int)date('n',$ts)], (int)date('Y',$ts));
    }
}
$viewsLabel = number_format($views, 0, ',', ' ') . ' vue' . ($views > 1 ? 's' : '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($metaDesc) ?>">
    <meta name="theme-color" content="#6366f1">
    <title><?= e($title) ?> — Tutos Vidéo</title>
    <meta property="og:type" content="video.other">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($metaDesc) ?>">
    <?php if ($youtubeId !== ''): ?>
        <meta property="og:image" content="https://img.youtube.com/vi/<?= e($youtubeId) ?>/hqdefault.jpg">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|jetbrains-mono:400,500,600" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(ASSETS_URL) ?>/css/style.css">
</head>
<body class="page-video">
<header class="site-header">
    <div class="container">
        <a class="brand" href="<?= e(BASE_URL) ?>" aria-label="Accueil Tutos Vidéo">
            <span class="brand-logo" aria-hidden="true"></span>
            <span class="brand-name">Tutos<span class="brand-accent">Vidéo</span></span>
        </a>
        <nav class="nav-main" aria-label="Navigation principale">
            <a href="<?= e(BASE_URL) ?>">Tutoriels</a>
            <a href="<?= e(BASE_URL) ?>?q=php">PHP</a>
            <a href="<?= e(BASE_URL) ?>?q=linux">Linux</a>
            <a href="<?= e(BASE_URL) ?>/admin/login" class="nav-admin">Admin</a>
        </nav>
    </div>
</header>

<nav class="breadcrumb container" aria-label="Fil d'Ariane">
    <ol>
        <li><a href="<?= e(BASE_URL) ?>">Accueil</a></li>
        <?php if ($category !== ''): ?>
            <li><a href="<?= e(BASE_URL) ?>?q=<?= urlencode($category) ?>"><?= e($category) ?></a></li>
        <?php endif; ?>
        <li aria-current="page"><?= e(mb_strimwidth($title, 0, 55, '…')) ?></li>
    </ol>
</nav>

<main class="video-layout container">
    <article class="video-article">
        <figure class="video-player-wrap">
            <?php if ($youtubeId !== ''): ?>
                <div class="video-player" data-youtube-id="<?= e($youtubeId) ?>">
                    <img src="https://img.youtube.com/vi/<?= e($youtubeId) ?>/maxresdefault.jpg"
                         alt="Aperçu : <?= e($title) ?>"
                         class="video-player-poster" width="1280" height="720"
                         onerror="this.onerror=null;this.src='https://img.youtube.com/vi/<?= e($youtubeId) ?>/hqdefault.jpg';">
                    <button class="video-player-btn" type="button" aria-label="Lire la vidéo : <?= e($title) ?>">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="32" height="32" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                    </button>
                </div>
            <?php else: ?>
                <div class="video-player video-player--error"><p>Vidéo indisponible.</p></div>
            <?php endif; ?>
            <figcaption class="sr-only">Lecteur vidéo : <?= e($title) ?></figcaption>
        </figure>

        <header class="video-header">
            <div class="video-eyebrow">
                <span class="badge badge--<?= e($level) ?>"><?= e($levelLabel) ?></span>
                <?php if ($category !== ''): ?>
                    <span class="video-eyebrow-sep" aria-hidden="true">·</span>
                    <span class="video-eyebrow-cat"><?= e($category) ?></span>
                <?php endif; ?>
                <?php if ($dateLabel !== ''): ?>
                    <span class="video-eyebrow-sep" aria-hidden="true">·</span>
                    <time class="video-eyebrow-date" datetime="<?= e($createdAt) ?>"><?= e($dateLabel) ?></time>
                <?php endif; ?>
            </div>
            <h1 class="video-title"><?= e($title) ?></h1>
            <ul class="video-meta" aria-label="Statistiques">
                <li>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    <?= e($viewsLabel) ?>
                </li>
                <?php if ($youtubeId !== ''): ?>
                    <li><a href="https://www.youtube.com/watch?v=<?= e($youtubeId) ?>" target="_blank" rel="noopener noreferrer">Voir sur YouTube</a></li>
                <?php endif; ?>
            </ul>
        </header>

        <?php if ($description !== ''): ?>
            <section class="video-section" aria-labelledby="desc-title">
                <h2 id="desc-title" class="video-section-title">Description</h2>
                <div class="video-prose"><?= nl2br(e($description)) ?></div>
            </section>
        <?php endif; ?>

        <?php if (!empty($tags)): ?>
            <section class="video-section" aria-labelledby="tags-title">
                <h2 id="tags-title" class="video-section-title">Mots-clés</h2>
                <ul class="tag-list">
                    <?php foreach ($tags as $tag): ?>
                        <li><a class="tag" href="<?= e(BASE_URL) ?>?q=<?= urlencode($tag) ?>">#<?= e($tag) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
    </article>

    <aside class="video-aside" aria-label="Informations complémentaires">
        <div class="aside-card">
            <h2 class="aside-title">Fiche du tutoriel</h2>
            <dl class="aside-list">
                <div><dt>Niveau</dt><dd><span class="badge badge--<?= e($level) ?>"><?= e($levelLabel) ?></span></dd></div>
                <?php if ($category !== ''): ?>
                    <div><dt>Catégorie</dt><dd><?= e($category) ?></dd></div>
                <?php endif; ?>
                <div><dt>Vues</dt><dd><?= number_format($views, 0, ',', ' ') ?></dd></div>
                <?php if ($dateLabel !== ''): ?>
                    <div><dt>Publication</dt><dd><?= e($dateLabel) ?></dd></div>
                <?php endif; ?>
            </dl>
        </div>
        <div class="aside-actions">
            <?php if ($youtubeId !== ''): ?>
                <a class="btn btn--primary btn--block" href="https://www.youtube.com/watch?v=<?= e($youtubeId) ?>" target="_blank" rel="noopener noreferrer">Ouvrir sur YouTube</a>
            <?php endif; ?>
            <a class="btn btn--ghost btn--block" href="<?= e(BASE_URL) ?>">Tous les tutoriels</a>
        </div>
    </aside>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a class="brand" href="<?= e(BASE_URL) ?>">
                    <span class="brand-logo" aria-hidden="true"></span>
                    <span class="brand-name">Tutos<span class="brand-accent">Vidéo</span></span>
                </a>
                <p style="margin-top:var(--space-3);color:#9ca3af;">Portfolio de tutoriels informatiques</p>
            </div>
            <div>
                <h4 class="footer-title">Navigation</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(BASE_URL) ?>">Tutoriels</a></li>
                    <li><a href="<?= e(BASE_URL) ?>?q=php">PHP</a></li>
                    <li><a href="<?= e(BASE_URL) ?>?q=linux">Linux</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Admin</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(BASE_URL) ?>/admin/login">Connexion</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">© <?= date('Y') ?> · Fait avec soin.</div>
    </div>
</footer>

<script>
(function(){
    var p = document.querySelector('.video-player[data-youtube-id]');
    if (!p) return;
    var b = p.querySelector('.video-player-btn');
    function load(){
        var id = p.getAttribute('data-youtube-id');
        if (!id || p.classList.contains('is-playing')) return;
        var f = document.createElement('iframe');
        f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0';
        f.title = 'Lecteur vidéo';
        f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
        f.allowFullscreen = true;
        f.loading = 'lazy';
        p.innerHTML = '';
        p.appendChild(f);
        p.classList.add('is-playing');
    }
    p.addEventListener('click', load);
    if (b) b.addEventListener('click', function(e){ e.stopPropagation(); load(); });
})();
</script>
</body>
</html>