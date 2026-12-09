<?php
declare(strict_types=1);

/** Helpers for the temples microsite. */

function clean_slug($value): string
{
    return preg_replace('/[^a-z0-9-]/', '', strtolower((string) $value)) ?? '';
}

/** Section tabs shown on every temples page. $active is the section key. */
function t_tabs(string $active): string
{
    $tabs = [
        'ayyappa'     => ['Ayyappa', 'temples/ayyappa'],
        'siva'        => ['Siva', 'temples/siva'],
        'divyadesams' => ['Divya Desams', 'temples/divyadesams'],
        'chanting'    => ['Chanting', 'temples/chanting'],
    ];
    $html = '<nav class="tabs" aria-label="Temples sections"><ul>';
    foreach ($tabs as $key => [$label, $path]) {
        $current = $key === $active ? ' aria-current="page"' : '';
        $html .= '<li><a href="' . e(u($path)) . '"' . $current . '>' . e($label) . '</a></li>';
    }
    return $html . '</ul></nav>';
}

/** Breadcrumb from [label => path|null] pairs; the last item is the current page. */
function t_crumbs(array $items): string
{
    $parts = [];
    $last = array_key_last($items);
    foreach ($items as $label => $path) {
        $parts[] = ($label === $last || $path === null)
            ? '<span aria-current="page">' . e($label) . '</span>'
            : '<a href="' . e(u($path)) . '">' . e($label) . '</a>';
    }
    return '<p class="crumbs">' . implode(' <span aria-hidden="true">/</span> ', $parts) . '</p>';
}

function t_map_url(string $query): string
{
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($query);
}

/** Lower-case, accent-light search text for the client-side filter. */
function search_blob(array $parts): string
{
    $text = strtolower(implode(' ', array_filter($parts, fn ($p) => $p !== null && $p !== '')));
    return strtr($text, ['ḻ' => 'zh', 'ḷ' => 'l', 'ā' => 'a', 'ī' => 'i', 'ū' => 'u']);
}

/** "1.2 MB" for a file under /assets. */
function size_label(string $assetPath): string
{
    $file = SITE_ROOT . '/assets/' . ltrim($assetPath, '/');
    if (!is_file($file)) {
        return '';
    }
    $bytes = filesize($file);
    return $bytes >= 1048576 ? number_format($bytes / 1048576, 1) . ' MB' : number_format(max(1, round($bytes / 1024))) . ' KB';
}

/** Numeric part of an id such as "216b". */
function id_num(string $id): int
{
    return (int) $id;
}

function chant_start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        session_start();
    }
}

function chant_is_authenticated(): bool
{
    return !empty($_SESSION['chant_authenticated']);
}

function chant_csrf_token(): string
{
    if (empty($_SESSION['chant_csrf'])) {
        $_SESSION['chant_csrf'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['chant_csrf'];
}

/** Validate credentials against SITE_ROOT/.htpasswd (bcrypt or crypt hashes). */
function chant_verify_credentials(string $username, string $password): bool
{
    $path = SITE_ROOT . '/.htpasswd';
    if ($username === '' || !is_readable($path)) {
        return false;
    }

    foreach ((array) file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        [$entryUser, $hash] = array_pad(explode(':', trim($line), 2), 2, '');
        if (hash_equals($entryUser, $username) && $hash !== '') {
            return password_verify($password, $hash) || hash_equals($hash, crypt($password, $hash));
        }
    }
    return false;
}
