<?php
$relative = str_replace('\\', '/', ltrim((string) ($_GET['file'] ?? ''), '/'));
$assetsRoot = realpath(SITE_ROOT . '/assets');
$pdfPath = $assetsRoot !== false ? realpath($assetsRoot . '/' . $relative) : false;
$validPath = $pdfPath !== false
    && is_file($pdfPath)
    && str_starts_with($pdfPath, $assetsRoot . DIRECTORY_SEPARATOR)
    && strtolower(pathinfo($pdfPath, PATHINFO_EXTENSION)) === 'pdf';

if (!$validPath) {
    http_response_code(404);
    $relative = '';
}

$fragment = (string) ($_GET['fragment'] ?? '');
$fragment = preg_match('/^[a-zA-Z0-9=&_-]+$/', $fragment) ? $fragment : '';
$return = (string) ($_GET['return'] ?? '');
$return = preg_match('#^[a-z0-9][a-z0-9/_-]*$#i', $return) ? $return : '';
$title = $relative !== '' ? pathinfo($relative, PATHINFO_FILENAME) : 'PDF not found';
$meta = [
    'title' => $title,
    'css'   => ['assets/css/profile.css?v=2'],
];
$viewerUrl = $relative !== '' ? asset($relative) . ($fragment !== '' ? '#' . $fragment : '') : '';
?>
<div class="container page-head pdf-page-head">
  <p class="eyebrow">Document viewer</p>
  <h1><?= e($title) ?></h1>
  <p><a href="<?= e($return !== '' ? u($return) : u()) ?>">&larr; Back to page</a></p>
</div>

<?php if ($viewerUrl !== ''): ?>
  <section class="container pdf-viewer" aria-label="PDF document">
    <iframe src="<?= e($viewerUrl) ?>" title="<?= e($title) ?> PDF"></iframe>
  </section>
<?php else: ?>
  <div class="container section"><p>The requested PDF could not be found.</p></div>
<?php endif; ?>
