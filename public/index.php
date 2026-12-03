<?php
// public/index.php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

// --- Autoload PSR-4 simplifié ---
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Database;
use App\Router;
use App\Video;
use App\ExternalLink;

// --- Configuration ---
$configFile = __DIR__ . '/../config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('Fichier de configuration manquant : config/config.php');
}
$config = require $configFile;

// --- Connexion BDD ---
$db = Database::getInstance($config['db']);

// --- Modèles ---
$videoModel        = new Video($db);
$externalLinkModel = new ExternalLink($db);
$router            = new Router();

// --- Constantes globales utilisées par les templates ---
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$baseUrl    = rtrim(str_replace('\\', '/', str_replace('/index.php', '', $scriptName)), '/');

if (!defined('BASE_PATH'))  { define('BASE_PATH',  $baseUrl); }
if (!defined('BASE_URL'))   { define('BASE_URL',   $baseUrl); }
if (!defined('ASSETS_URL')) { define('ASSETS_URL', $baseUrl . '/assets'); }

// --- Token CSRF ---
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// --- Routes ---
$router->get('/', function () use ($videoModel, $externalLinkModel) {
    $page   = max(1, (int)($_GET['page'] ?? 1));
    $search = trim($_GET['q'] ?? '');
    $data   = $videoModel->listAll($page, 12, $search ?: null);
    $externalLinks = $externalLinkModel->listAll();
    require __DIR__ . '/../templates/home.php';
});

$router->get('/video/{slug}', function ($params) use ($videoModel) {
    $video = $videoModel->findBySlug($params['slug']);
    if (!$video) {
        http_response_code(404);
        exit('Vidéo introuvable');
    }
    $videoModel->incrementViews((int)$video['id']);
    require __DIR__ . '/../templates/video.php';
});

$router->get('/api/videos', function () use ($videoModel) {
    header('Content-Type: application/json; charset=utf-8');
    $page   = max(1, (int)($_GET['page'] ?? 1));
    $search = $_GET['q'] ?? null;
    echo json_encode($videoModel->listAll($page, 12, $search));
});

$router->get('/admin', function () use ($db) {
    if (empty($_SESSION['admin'])) {
        header('Location: ' . BASE_URL . '/admin/login');
        exit;
    }
    $videos = $db->query("SELECT * FROM videos ORDER BY created_at DESC")->fetchAll();
    require __DIR__ . '/../templates/admin/dashboard.php';
});

$router->get('/admin/login', function () {
    require __DIR__ . '/../templates/admin/login.php';
});

$router->post('/admin/login', function () use ($db) {
    $stmt = $db->prepare("SELECT * FROM admins WHERE username = :u");
    $stmt->execute([':u' => $_POST['username'] ?? '']);
    $admin = $stmt->fetch();

    if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
        $_SESSION['admin'] = $admin['id'];
        header('Location: ' . BASE_URL . '/admin');
    } else {
        header('Location: ' . BASE_URL . '/admin/login?error=1');
    }
    exit;
});

$router->get('/admin/logout', function () {
    unset($_SESSION['admin']);
    header('Location: ' . BASE_URL . '/admin/login');
    exit;
});

$router->post('/admin/videos', function () use ($videoModel) {
    if (empty($_SESSION['admin'])) { http_response_code(403); exit; }
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('CSRF invalide');
    }
    $youtubeId = \App\YouTubeHelper::extractId($_POST['youtube_url'] ?? '');
    if (!$youtubeId) {
        header('Location: ' . BASE_URL . '/admin?error=url_invalide');
        exit;
    }
    $videoModel->create([
        'title'       => $_POST['title'],
        'youtube_id'  => $youtubeId,
        'description' => $_POST['description'] ?? '',
        'category_id' => (int)($_POST['category_id'] ?? 0) ?: null,
        'level'       => $_POST['level'] ?? 'debutant',
        'tags'        => $_POST['tags'] ?? null,
    ]);
    header('Location: ' . BASE_URL . '/admin?success=1');
    exit;
});

$router->post('/admin/videos/{id}/delete', function ($params) use ($videoModel) {
    if (empty($_SESSION['admin'])) { http_response_code(403); exit; }
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('CSRF invalide');
    }
    $videoModel->delete((int)$params['id']);
    header('Location: ' . BASE_URL . '/admin?deleted=1');
    exit;
});

// --- Normalisation de l'URI (WAMP + Linux + sous-répertoire) ---
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

if (!empty($_SERVER['PATH_INFO'])) {
    $uri = $_SERVER['PATH_INFO'];
} else {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $baseDir    = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    if ($baseDir !== '' && $baseDir !== '.' && $baseDir !== '/' && str_starts_with($uri, $baseDir)) {
        $uri = substr($uri, strlen($baseDir));
    }
    if (str_starts_with($uri, '/index.php')) {
        $uri = substr($uri, strlen('/index.php'));
    }
}

$uri = preg_replace('#/+#', '/', (string)$uri);
if ($uri === '' || $uri === '/') {
    $uri = '/';
}

// --- Dispatch (HEAD → GET) ---
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'HEAD') {
    $method = 'GET';
}
$router->dispatch($method, $uri);