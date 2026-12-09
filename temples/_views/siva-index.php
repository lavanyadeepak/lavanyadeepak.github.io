<?php
/** @var array $d */
$meta['title'] = 'Siva temples';
$meta['description'] = 'Siva temples of the Tevaram by region: deities, theerthams, pathigam and how to reach each temple.';

$distinct = count(array_unique(array_map(fn ($t) => id_num($t['id']), $d['temples'])));
?>
<div class="container page-head">
  <?= t_crumbs(['Temples' => 'temples/', 'Siva' => null]) ?>
  <p class="eyebrow">Tevaram sthalams</p>
  <h1>Siva temples</h1>
  <p class="lead"><?= e($d['note']) ?></p>
  <?= t_tabs('siva') ?>
</div>

<section class="container section" aria-labelledby="regions-h">
  <div class="section-head">
    <h2 id="regions-h">Choose a region</h2>
    <p class="muted"><?= e(count($d['temples'])) ?> entries covering <?= e($distinct) ?> of the <?= e($d['expected']) ?> numbered temples; the rest will be added as lists are completed.</p>
  </div>
  <div class="card-row">
    <?php foreach ($d['regions'] as $r): ?>
      <a class="card card-tile" href="<?= e(u('temples/siva/' . $r['key'])) ?>">
        <div class="card-bar temples"></div>
        <h3><?= e($r['name']) ?></h3>
        <p>Nos. <?= e($r['first']) ?> to <?= e($r['last']) ?></p>
        <span class="card-meta"><?= e($r['count']) ?> <?= $r['count'] === 1 ? 'temple' : 'temples' ?></span>
      </a>
    <?php endforeach; ?>
  </div>
  <p style="margin-top:32px"><a class="btn btn-ghost" href="<?= e(u('temples/siva/all')) ?>">Search all <?= e(count($d['temples'])) ?> temples</a></p>
</section>
