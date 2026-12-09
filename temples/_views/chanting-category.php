<?php
/** @var array $category */
/** @var array $chants */
$meta['title'] = $category['name'] . ' | Chanting';
$meta['description'] = 'Chants for ' . $category['name'] . ': press play to listen.';
?>
<div class="container page-head">
  <?= t_crumbs(['Temples' => 'temples/', 'Chanting' => 'temples/chanting', $category['name'] => null]) ?>
  <p class="eyebrow">Chanting</p>
  <h1><?= e($category['name']) ?></h1>
  <?= t_tabs('chanting') ?>
</div>

<section class="container section">
  <ul class="chant-list">
    <?php foreach ($chants as $c): ?>
      <li class="chant">
        <h3><?= e($c['name']) ?></h3>
        <?php if ($c['origin']): ?><p class="muted"><?= e($c['origin']) ?></p><?php endif; ?>
        <audio controls preload="none" src="<?= e($c['url']) ?>">
          <a href="<?= e($c['url']) ?>">Listen to <?= e($c['name']) ?></a>
        </audio>
      </li>
    <?php endforeach; ?>
  </ul>
  <p><a href="<?= e(u('temples/chanting')) ?>">&larr; All categories</a></p>
</section>
