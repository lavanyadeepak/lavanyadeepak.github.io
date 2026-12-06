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
];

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

    if (preg_match_all('/\[[A-Z][A-Z0-9 ]{3,}\]|REPLACE_WITH_[A-Z_]+/', $raw, $m)) {
        echo "todo  {$name}.json still has: " . implode(', ', array_unique($m[0])) . "\n";
    }
}

exit($errors ? 1 : 0);
