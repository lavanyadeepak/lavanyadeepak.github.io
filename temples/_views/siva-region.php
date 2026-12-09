<?php
/** @var array $d */
/** @var array $region */
/** @var array $temples */
$meta['title'] = $region['name'] . ' | Siva temples';
$meta['description'] = 'Siva temples in ' . $region['name'] . ': deities, theerthams, pathigam and how to reach each temple.';

$regionNames = [];
foreach ($d['regions'] as $r) {
    $regionNames[$r['key']] = $r['name'];
}
?>
<div class="container page-head">
  <?= t_crumbs(['Temples' => 'temples/', 'Siva' => 'temples/siva', $region['name'] => null]) ?>
  <p class="eyebrow">Siva temples</p>
  <h1><?= e($region['name']) ?></h1>
  <?php if (!empty($region['pdf'])): ?>
    <?php $regionReturn = 'temples/siva/' . ($region['key'] === 'all' ? 'all' : $region['key']); ?>
    <p class="lead"><a href="<?= e(pdf_viewer_url($region['pdf'], $regionReturn)) ?>">Original PDF list</a> (<?= e(size_label($region['pdf'])) ?>)</p>
  <?php endif; ?>
  <?= t_tabs('siva') ?>
</div>

<section class="container section">
  <div class="filter" hidden data-filter-box>
    <label for="q">Search these temples</label>
    <input id="q" type="search" placeholder="Name, deity, place, hymn singer" data-filter autocomplete="off">
    <span class="muted" data-filter-count aria-live="polite"></span>
  </div>

  <div class="t-grid">
    <?php foreach ($temples as $t):
        $place = $t['place'] ? $t['place'] . ($t['state'] ? ', ' . $t['state'] : '') : '';
        $mapQuery = $t['name'] . ' temple ' . ($place !== '' ? $place : mb_substr($t['access'], 0, 60));
        $blob = search_blob([$t['id'], $t['name'], implode(' ', $t['deities']), $t['place'], $t['state'], implode(' ', $t['pathigam']), $t['theerthams'], $t['sthalaVriksham'], $t['access']]);
    ?>
      <article class="t-card" id="<?= e($t['slug']) ?>" data-search="<?= e($blob) ?>">
        <p class="t-num">No. <?= e($t['id']) ?><?= $region['key'] === 'all' ? ' &middot; ' . e($regionNames[$t['region']] ?? '') : '' ?></p>
        <h3><?= e($t['name']) ?></h3>
        <?php if ($t['deities']): ?><p class="t-deities"><?= e(implode(', ', $t['deities'])) ?></p><?php endif; ?>
        <dl class="facts">
          <?php if ($t['theerthams']): ?><div><dt>Theertham</dt><dd><?= e($t['theerthams']) ?></dd></div><?php endif; ?>
          <?php if ($t['sthalaVriksham']): ?><div><dt>Sthala vriksham</dt><dd><?= e($t['sthalaVriksham']) ?></dd></div><?php endif; ?>
          <?php if ($t['pathigam']): ?><div><dt>Hymns by</dt><dd><?= e(implode(', ', $t['pathigam'])) ?></dd></div><?php endif; ?>
          <?php if ($t['posture']): ?><div><dt>Posture</dt><dd><?= e($t['posture']) ?></dd></div><?php endif; ?>
          <?php if ($t['prathyaksham']): ?><div><dt>Seen by</dt><dd><?= e($t['prathyaksham']) ?></dd></div><?php endif; ?>
          <?php if ($t['access']): ?><div><dt>How to reach</dt><dd><?= e($t['access']) ?></dd></div><?php endif; ?>
        </dl>
        <a class="t-map" href="<?= e(t_map_url($mapQuery)) ?>" rel="noopener">Find on map</a>
      </article>
    <?php endforeach; ?>
  </div>
</section>
