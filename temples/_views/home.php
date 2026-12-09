<?php
$meta['title'] = 'Global Hindu Temple Network';
$meta['description'] = 'Ayyappa resources, Siva temples, the 108 Divya Desams and chants for the prayer hall.';

$siva    = data('siva');
$divya   = data('divyadesams');
$chants  = data('chants');
$ayyappa = data('ayyappa');

$ayyappaCount = 1 + array_sum(array_map(fn ($g) => count($g['items']), $ayyappa['groups'])) + count($ayyappa['guide']['pages']);
?>
<div class="container page-head">
  <p class="eyebrow">Global Hindu Temple Network</p>
  <h1>Temples, hymns and pilgrimage</h1>
  <p class="lead">Temples, prayers and chants gathered in one place, with a page for each region and a search for every list.</p>
</div>

<section class="container section" aria-label="Sections">
  <div class="card-row">
    <a class="card card-tile card-quad" href="<?= e(u('temples/ayyappa')) ?>">
      <div class="card-bar temples"></div>
      <h3>Ayyappa</h3>
      <p>Prayer book, history, mantras and the Sabarimala pilgrimage.</p>
      <span class="card-meta"><?= e($ayyappaCount) ?> documents</span>
    </a>
    <a class="card card-tile card-quad" href="<?= e(u('temples/siva')) ?>">
      <div class="card-bar temples"></div>
      <h3>Siva temples</h3>
      <p>Tevaram temples by region, with deities, theerthams and how to reach them.</p>
      <span class="card-meta"><?= e(count($siva['temples'])) ?> temples in <?= e(count($siva['regions'])) ?> regions</span>
    </a>
    <a class="card card-tile card-quad" href="<?= e(u('temples/divyadesams')) ?>">
      <div class="card-bar temples"></div>
      <h3>Divya Desams</h3>
      <p>The 108 abodes of Lord Vishnu praised by the Alvars.</p>
      <span class="card-meta">108 temples in <?= e(count($divya['regions'])) ?> regions</span>
    </a>
    <a class="card card-tile card-quad" href="<?= e(u('temples/chanting')) ?>">
      <div class="card-bar temples"></div>
      <h3>Chanting</h3>
      <p>Choose a hymn and begin praying.</p>
      <span class="card-meta"><?= e(count($chants['chants'])) ?> chants in <?= e(count($chants['categories'])) ?> categories</span>
    </a>
  </div>
</section>
