<?php
declare(strict_types=1);

/**
 * Router for the animal welfare microsite.
 *   /paws/                home
 *   /paws/<page>          campaigns | resources | report | get-involved (defined in data/paws.json)
 * Add or rename pages by editing data/paws.json; no code change is needed.
 */
require __DIR__ . '/../shared/bootstrap.php';

$d       = data('paws');
$pages   = $d['pages'] ?? [];
$section = preg_replace('/[^a-z0-9-]/', '', strtolower((string) ($_GET['section'] ?? ''))) ?? '';

$meta = [
    'nav' => 'paws',
    'css' => ['assets/css/profile.css', 'assets/css/microsite.css'],
];

$current = null;
foreach ($pages as $p) {
    if ($p['key'] === $section) {
        $current = $p;
    }
}

if ($section !== '' && $current === null) {
    http_response_code(404);
}

/** Tabs for the four pages. */
$tabs = function (string $active) use ($pages): string {
    $html = '<nav class="tabs" aria-label="Animal welfare sections"><ul>';
    foreach ($pages as $p) {
        $cur = $p['key'] === $active ? ' aria-current="page"' : '';
        $html .= '<li><a href="' . e(u('paws/' . $p['key'])) . '"' . $cur . '>' . e($p['title']) . '</a></li>';
    }
    return $html . '</ul></nav>';
};

ob_start();
if ($section === '') {
    $meta['title'] = 'Animal welfare';
    $meta['description'] = 'Street dog welfare: campaigns, resources and ways to help.';
    ?>
    <div class="container page-head">
      <p class="eyebrow">Animal welfare</p>
      <h1>For the dogs on our streets</h1>
      <p class="lead">Campaigns, resources and ways to help. This site is being built, one page at a time.</p>
      <?= $tabs('') ?>
    </div>
    <section class="container section">
      <div class="card-row">
        <?php foreach ($pages as $p): ?>
          <a class="card card-tile" href="<?= e(u('paws/' . $p['key'])) ?>">
            <div class="card-bar paws"></div>
            <h3><?= e($p['title']) ?></h3>
            <p><?= e($p['lead']) ?></p>
            <span class="card-meta">Coming soon</span>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
} elseif ($current === null) {
    $meta['title'] = 'Page not found';
    ?>
    <div class="container page-head">
      <p class="eyebrow">404</p>
      <h1>Page not found</h1>
      <p class="lead">That page does not exist, or has moved.</p>
      <?= $tabs('') ?>
      <p style="margin-top:24px"><a class="btn btn-primary" href="<?= e(u('paws/')) ?>">Back to animal welfare</a></p>
    </div>
    <?php
} else {
    $meta['title'] = $current['title'] . ' | Animal welfare';
    $meta['description'] = $current['lead'];
    ?>
    <div class="container page-head">
      <p class="crumbs"><a href="<?= e(u('paws/')) ?>">Animal welfare</a> <span aria-hidden="true">/</span> <span aria-current="page"><?= e($current['title']) ?></span></p>
      <p class="eyebrow">Animal welfare</p>
      <h1><?= e($current['title']) ?></h1>
      <p class="lead"><?= e($current['lead']) ?></p>
      <?= $tabs($current['key']) ?>
    </div>
    <section class="container section">
      <div class="placeholder-box">
        <p class="eyebrow">Coming soon</p>
        <h2>This page is a placeholder</h2>
        <p class="muted">Planned for this page:</p>
        <ul class="plain-list">
          <?php foreach ($current['planned'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
        </ul>
        <p style="margin-top:24px"><a class="btn btn-ghost" href="<?= e(u('contact')) ?>">Get in touch meanwhile</a></p>
      </div>
    </section>
    <?php
}
render_page('paws', $meta, (string) ob_get_clean());
