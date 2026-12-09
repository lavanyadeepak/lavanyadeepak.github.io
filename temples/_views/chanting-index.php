<?php
/** @var array $d */
$meta['title'] = 'Chanting';
$meta['description'] = 'Hymns and chants for the prayer hall, grouped by deity. Choose a category and press play.';
?>
<div class="container page-head">
  <?= t_crumbs(['Temples' => 'temples/', 'Chanting' => null]) ?>
  <p class="eyebrow">Prayer hall</p>
  <h1>Chanting</h1>
  <p class="lead">Choose a category, pick a hymn and begin praying.</p>
  <?= t_tabs('chanting') ?>
</div>

<section class="container section" aria-labelledby="cats-h">
  <div class="section-head"><h2 id="cats-h"><?= e(count($d['chants'])) ?> chants</h2></div>
  <div class="card-row">
    <?php foreach ($d['categories'] as $c): ?>
      <a class="card card-tile card-small" href="<?= e(u('temples/chanting/' . $c['key'])) ?>">
        <h3><?= e($c['name']) ?></h3>
        <span class="card-meta"><?= e($c['count']) ?> <?= $c['count'] === 1 ? 'chant' : 'chants' ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
