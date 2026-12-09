<?php
/** @var array $d */
$meta['title'] = '108 Divya Desams';
$meta['description'] = 'The 108 Divya Desams, abodes of Lord Vishnu praised by the Alvars, by region with deity, consort and location.';
?>
<div class="container page-head">
  <?= t_crumbs(['Temples' => 'temples/', 'Divya Desams' => null]) ?>
  <p class="eyebrow">Vishnu temples praised by the Alvars</p>
  <h1>108 Divya Desams</h1>
  <p class="lead"><?= e($d['note']) ?></p>
  <?= t_tabs('divyadesams') ?>
</div>

<section class="container section" aria-labelledby="regions-h">
  <div class="section-head"><h2 id="regions-h">Choose a region</h2></div>
  <div class="card-row">
    <?php foreach ($d['regions'] as $r): ?>
      <a class="card card-tile" href="<?= e(u('temples/divyadesams/' . $r['key'])) ?>">
        <div class="card-bar temples"></div>
        <h3><?= e($r['name']) ?></h3>
        <p>Nos. <?= e($r['from']) ?> to <?= e($r['to']) ?></p>
        <span class="card-meta"><?= e($r['count']) ?> <?= $r['count'] === 1 ? 'temple' : 'temples' ?></span>
      </a>
    <?php endforeach; ?>
  </div>
  <p style="margin-top:32px"><a class="btn btn-ghost" href="<?= e(u('temples/divyadesams/all')) ?>">Search all 108</a></p>
  <p class="muted source-note"><?= e($d['source']) ?></p>
</section>
