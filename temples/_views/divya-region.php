<?php
/** @var array $d */
/** @var array $region */
/** @var array $temples */
$meta['title'] = $region['name'] . ' | Divya Desams';
$meta['description'] = 'Divya Desams in ' . $region['name'] . ': temple, Perumal, Thayar and location.';

$regionNames = [];
foreach ($d['regions'] as $r) {
    $regionNames[$r['key']] = $r['name'];
}
?>
<div class="container page-head">
  <?= t_crumbs(['Temples' => 'temples/', 'Divya Desams' => 'temples/divyadesams', $region['name'] => null]) ?>
  <p class="eyebrow">Divya Desams</p>
  <h1><?= e($region['name']) ?></h1>
  <?= t_tabs('divyadesams') ?>
</div>

<section class="container section">
  <div class="filter" hidden data-filter-box>
    <label for="q">Search these temples</label>
    <input id="q" type="search" placeholder="Temple, Perumal, Thayar, place" data-filter autocomplete="off">
    <span class="muted" data-filter-count aria-live="polite"></span>
  </div>

  <div class="t-grid">
    <?php foreach ($temples as $t):
        $mapQuery = $t['name'] . ' ' . $t['place'] . ($t['state'] ? ', ' . $t['state'] : '');
        $blob = search_blob([$t['id'], $t['name'], $t['perumal'], implode(' ', $t['thayar']), $t['place'], $t['state']]);
        $onEarth = $t['region'] !== 'celestial';
    ?>
      <article class="t-card" id="<?= e($t['slug']) ?>" data-search="<?= e($blob) ?>">
        <p class="t-num">No. <?= e($t['id']) ?><?= $region['key'] === 'all' ? ' &middot; ' . e($regionNames[$t['region']] ?? '') : '' ?></p>
        <h3><?= e($t['name']) ?></h3>
        <p class="t-deities"><?= e($t['perumal']) ?></p>
        <dl class="facts">
          <?php if ($t['thayar']): ?><div><dt>Thayar</dt><dd><?= e(implode(', ', $t['thayar'])) ?></dd></div><?php endif; ?>
          <div><dt>Place</dt><dd><?= e($t['place']) ?><?= $t['state'] ? ', ' . e($t['state']) : '' ?></dd></div>
        </dl>
        <?php if ($onEarth): ?>
          <a class="t-map" href="<?= e(t_map_url($mapQuery)) ?>" rel="noopener">Find on map</a>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>
