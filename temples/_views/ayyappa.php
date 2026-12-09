<?php
/** @var array $d */
$meta['title'] = 'Ayyappa';
$meta['description'] = $d['lead'];
$book = $d['prayerBook'];
?>
<div class="container page-head">
  <?= t_crumbs(['Temples' => 'temples/', 'Ayyappa' => null]) ?>
  <p class="eyebrow">Swami Ayyappan</p>
  <h1>Ayyappa</h1>
  <p class="lead"><?= e($d['lead']) ?></p>
  <?= t_tabs('ayyappa') ?>
</div>

<section class="container section" aria-labelledby="book-h">
  <div class="section-head">
    <h2 id="book-h"><?= e($book['title']) ?></h2>
    <p class="muted"><?= e($book['credit']) ?> &middot; <?= e($book['pages']) ?> pages &middot; PDF <?= e(size_label($book['file'])) ?></p>
  </div>
  <div class="two-col">
    <ol class="toc">
      <?php foreach ($book['contents'] as $item): ?>
        <li><a href="<?= e(pdf_viewer_url($book['file'] . '#page=' . $item['page'], 'temples/ayyappa')) ?>"><?= e($item['title']) ?></a> <span class="muted">p. <?= e($item['page']) ?></span></li>
      <?php endforeach; ?>
    </ol>
    <div>
      <a class="btn btn-primary" href="<?= e(pdf_viewer_url($book['file'], 'temples/ayyappa')) ?>">Open the prayer book</a>
    </div>
  </div>
</section>

<?php foreach ($d['groups'] as $group): ?>
<section class="container section" aria-labelledby="<?= e($group['key']) ?>-h">
  <div class="section-head"><h2 id="<?= e($group['key']) ?>-h"><?= e($group['title']) ?></h2></div>
  <ul class="doc-list">
    <?php foreach ($group['items'] as $item): ?>
      <li>
        <a href="<?= e(pdf_viewer_url($item['file'], 'temples/ayyappa')) ?>"><?= e($item['title']) ?></a>
        <span class="muted"><?= e($item['pages']) ?> <?= $item['pages'] === 1 ? 'page' : 'pages' ?> &middot; PDF <?= e(size_label($item['file'])) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endforeach; ?>

<section class="container section" aria-labelledby="guide-h">
  <div class="section-head">
    <h2 id="guide-h"><?= e($d['guide']['title']) ?></h2>
    <p class="muted"><?= e($d['guide']['description']) ?></p>
  </div>
  <ul class="page-grid">
    <?php foreach ($d['guide']['pages'] as $p): ?>
      <li><a href="<?= e(pdf_viewer_url($p['file'], 'temples/ayyappa')) ?>"><span class="page-n"><?= e($p['n']) ?></span><span><?= e($p['label']) ?></span></a></li>
    <?php endforeach; ?>
  </ul>
</section>
