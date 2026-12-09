<?php
declare(strict_types=1);

/**
 * Shared helpers for the profile site and its microsites (/temples, /paws).
 * Include with: require __DIR__ . '/shared/bootstrap.php';  (path relative to the caller)
 */

define('SITE_ROOT', dirname(__DIR__));

/** Escape for HTML output. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Load /data/<name>.json as an array (cached). Returns [] if missing or invalid. */
function data(string $name): array
{
    static $cache = [];
    $name = basename($name);
    if (!isset($cache[$name])) {
        $path = SITE_ROOT . '/data/' . $name . '.json';
        $decoded = is_file($path) ? json_decode((string) file_get_contents($path), true) : null;
        $cache[$name] = is_array($decoded) ? $decoded : [];

        // chants.prod.json is the publishing source for recording metadata.
        // Overlay its authorization flag without duplicating the full dataset
        // in the site-facing data file.
        if ($name === 'chants' && isset($cache[$name]['chants']) && is_file(SITE_ROOT . '/chants.prod.json')) {
            $published = json_decode((string) file_get_contents(SITE_ROOT . '/chants.prod.json'), true);
            $authorization = [];
            if (is_array($published)) {
                foreach ($published as $chant) {
                    if (is_array($chant) && isset($chant['chanturl'])) {
                        $authorization[(string) $chant['chanturl']] = strtolower((string) ($chant['authorization'] ?? 'no'));
                    }
                }
            }
            foreach ($cache[$name]['chants'] as &$chant) {
                $url = (string) ($chant['url'] ?? '');
                $chant['authorization'] = $authorization[$url] ?? 'no';
            }
            unset($chant);
        }
    }
    return $cache[$name];
}

function site(): array
{
    return data('site');
}

/**
 * Resolve the URL prefix for this installation.
 *
 * An empty base_path is convenient for a domain-root install, but the same
 * files may also be served from a sub-folder (for example /lavanyadeepak/).
 * In that case SCRIPT_NAME gives us the sub-folder without requiring a local
 * config change. Explicit base_path remains authoritative for hosted installs.
 */
function base_path(): string
{
    $configured = trim((string) (site()['base_path'] ?? ''));
    if ($configured !== '') {
        return '/' . trim(str_replace('\\', '/', $configured), '/');
    }

    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $script = '/' . ltrim($script, '/');

    // Microsites execute from /<base>/temples/index.php or /<base>/paws/index.php.
    if (preg_match('#^(.*)/(?:temples|paws)/index\.php$#', $script, $matches)) {
        // The prefix is empty when a microsite is installed at the domain
        // root (for example /temples/index.php).
        return rtrim($matches[1], '/');
    }

    return rtrim(str_replace('\\', '/', dirname($script)), '/');
}

/** Site-relative URL, honouring base_path from data/site.json (for sub-folder installs). */
function u(string $path = ''): string
{
    $base = base_path();
    return $base . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return u('assets/' . ltrim($path, '/'));
}

/** Build a site-local viewer URL for an asset PDF, preserving an optional page fragment. */
function pdf_viewer_url(string $file, string $return = ''): string
{
    [$path, $fragment] = array_pad(explode('#', $file, 2), 2, '');
    $query = [
        'page' => 'pdf',
        'file' => ltrim($path, '/'),
    ];
    if ($fragment !== '') {
        $query['fragment'] = $fragment;
    }
    if ($return !== '') {
        $query['return'] = trim($return, '/');
    }
    return u('?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986));
}

/** "2021-03-01" -> "Mar 2021"; empty -> "Present". */
function month_year(?string $date): string
{
    if ($date === null || $date === '') {
        return 'Present';
    }
    $ts = strtotime($date);
    return $ts ? date('M Y', $ts) : '';
}

/** Wrap page content in the shared layout. $theme: profile | temples | paws. */
function render_page(string $theme, array $meta, string $content): void
{
    $site = site();
    require __DIR__ . '/layout.php';
}
