<?php
declare(strict_types=1);

/**
 * Router for the Global Hindu Temple Network microsite.
 *   /temples/                      home
 *   /temples/ayyappa               Ayyappa resources
 *   /temples/siva[/<region|all>]   Siva temples
 *   /temples/divyadesams[/<region|all>]
 *   /temples/chanting[/<category>]
 */
require __DIR__ . '/../shared/bootstrap.php';
require __DIR__ . '/_lib.php';

$section = clean_slug($_GET['section'] ?? '');
$sub     = clean_slug($_GET['sub'] ?? '');
$authError = '';

if ($section === 'chanting') {
    chant_start_session();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $csrf = (string) ($_POST['csrf'] ?? '');
        if (!hash_equals(chant_csrf_token(), $csrf)) {
            $authError = 'Your session expired. Please try again.';
        } elseif (($_POST['auth_action'] ?? '') === 'logout') {
            unset($_SESSION['chant_authenticated']);
            header('Location: ' . strtok((string) $_SERVER['REQUEST_URI'], '?'));
            exit;
        } elseif (chant_verify_credentials(trim((string) ($_POST['username'] ?? '')), (string) ($_POST['password'] ?? ''))) {
            $_SESSION['chant_authenticated'] = true;
            header('Location: ' . strtok((string) $_SERVER['REQUEST_URI'], '?'));
            exit;
        } else {
            $authError = 'The username or password was not recognised.';
        }
    }
}

$meta = [
    'nav' => 'temples',
    'css' => ['assets/css/profile.css', 'assets/css/microsite.css'],
    'js'  => [],
];
$view = 'home';
$vars = [];

/** Find a region by key in a data file, or null. */
$findRegion = function (array $regions, string $key): ?array {
    foreach ($regions as $r) {
        if ($r['key'] === $key) {
            return $r;
        }
    }
    return null;
};

switch ($section) {
    case '':
        break;

    case 'ayyappa':
        $view = 'ayyappa';
        $vars['d'] = data('ayyappa');
        break;

    case 'siva':
        $d = data('siva');
        if ($sub === '') {
            $view = 'siva-index';
        } elseif ($sub === 'all') {
            $view = 'siva-region';
            $vars['region'] = ['key' => 'all', 'name' => 'All Siva temples', 'count' => count($d['temples'])];
            $vars['temples'] = $d['temples'];
        } elseif ($r = $findRegion($d['regions'], $sub)) {
            $view = 'siva-region';
            $vars['region'] = $r;
            $vars['temples'] = array_values(array_filter($d['temples'], fn ($t) => $t['region'] === $sub));
        } else {
            $view = '404';
        }
        $vars['d'] = $d;
        $meta['js'][] = 'assets/js/filter.js';
        break;

    case 'divyadesams':
        $d = data('divyadesams');
        if ($sub === '') {
            $view = 'divya-index';
        } elseif ($sub === 'all') {
            $view = 'divya-region';
            $vars['region'] = ['key' => 'all', 'name' => 'All 108 Divya Desams', 'count' => 108];
            $vars['temples'] = $d['temples'];
        } elseif ($r = $findRegion($d['regions'], $sub)) {
            $view = 'divya-region';
            $vars['region'] = $r;
            $vars['temples'] = array_values(array_filter($d['temples'], fn ($t) => $t['region'] === $sub));
        } else {
            $view = '404';
        }
        $vars['d'] = $d;
        $meta['js'][] = 'assets/js/filter.js';
        break;

    case 'chanting':
        $d = data('chants');
        if ($sub === '') {
            $view = 'chanting-index';
        } elseif ($r = $findRegion($d['categories'], $sub)) {
            $view = 'chanting-category';
            $vars['category'] = $r;
            $vars['chants'] = array_values(array_filter($d['chants'], fn ($c) => $c['categoryKey'] === $sub));
        } else {
            $view = '404';
        }
        $vars['d'] = $d;
        $vars['authError'] = $authError;
        break;

    default:
        $view = '404';
}

if ($view === '404') {
    http_response_code(404);
}

extract($vars);
ob_start();
require __DIR__ . '/_views/' . $view . '.php';
render_page('temples', $meta, (string) ob_get_clean());
