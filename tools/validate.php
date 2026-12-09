<?php
declare(strict_types=1);

/**
 * Run before uploading:  php tools/validate.php
 * Checks every data/*.json file parses, has the keys the pages need, and lists leftover [PLACEHOLDERS].
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

$dir = dirname(__DIR__) . '/data';
$required = [
    'site'     => ['name', 'penName', 'nav', 'social', 'about', 'faith', 'contact_endpoint'],
    'resume'   => ['basics', 'education', 'skills', 'awards', 'work'],
    'projects' => ['projects'],
    'writing'  => ['blogs', 'tips'],
    'siva'        => ['regions', 'temples'],
    'divyadesams' => ['regions', 'temples'],
    'chants'      => ['categories', 'chants'],
    'ayyappa'     => ['prayerBook', 'groups', 'guide'],
    'paws'        => ['pages'],
];

/** Collect every "file"/"pdf" path mentioned in a data structure. */
function referenced_files($node, array &$out = []): array
{
    if (is_array($node)) {
        foreach ($node as $k => $v) {
            if (($k === 'file' || $k === 'pdf') && is_string($v)) {
                $out[] = $v;
            } else {
                referenced_files($v, $out);
            }
        }
    }
    return $out;
}

$errors = 0;
foreach (glob($dir . '/*.json') as $file) {
    $name = basename($file, '.json');
    $raw = (string) file_get_contents($file);
    $json = json_decode($raw, true);

    if ($json === null && json_last_error() !== JSON_ERROR_NONE) {
        echo "FAIL  {$name}.json: " . json_last_error_msg() . "\n";
        $errors++;
        continue;
    }

    $missing = array_diff($required[$name] ?? [], array_keys($json));
    if ($missing) {
        echo "FAIL  {$name}.json: missing keys " . implode(', ', $missing) . "\n";
        $errors++;
    } else {
        echo "ok    {$name}.json\n";
    }

    // Linked PDFs and downloads must exist under /assets
    foreach (referenced_files($json) as $rel) {
        if (!is_file(dirname(__DIR__) . '/assets/' . $rel)) {
            echo "FAIL  {$name}.json: missing file assets/{$rel}\n";
            $errors++;
        }
    }

    if (preg_match_all('/\[[A-Z][A-Z0-9 ]{3,}\]|REPLACE_WITH_[A-Z_]+/', $raw, $m)) {
        echo "todo  {$name}.json still has: " . implode(', ', array_unique($m[0])) . "\n";
    }
}

exit($errors ? 1 : 0);
