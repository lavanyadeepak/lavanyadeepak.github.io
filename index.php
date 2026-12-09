<?php
declare(strict_types=1);

require __DIR__ . '/shared/bootstrap.php';

// Whitelist of profile pages: route key => template in /pages
$routes = [
    'home'    => 'home',
    'about'   => 'about',
    'work'    => 'work',
    'writing' => 'writing',
    'lavanya' => 'lavanya',
    'contact' => 'contact',
    'pdf'     => 'pdf',
];

$key = isset($_GET['page']) ? (string) $_GET['page'] : 'home';
if ($key === '') {
    $key = 'home';
}

if (!preg_match('/^[a-z0-9-]+$/', $key) || !isset($routes[$key])) {
    http_response_code(404);
    $template = '404';
} else {
    $template = $routes[$key];
}

$meta = [];
ob_start();
require __DIR__ . '/pages/' . $template . '.php';
$content = ob_get_clean();

render_page('profile', $meta, $content);
