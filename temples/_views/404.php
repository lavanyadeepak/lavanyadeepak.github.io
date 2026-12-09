<?php
$meta['title'] = 'Page not found';
?>
<div class="container page-head">
  <p class="eyebrow">404</p>
  <h1>Page not found</h1>
  <p class="lead">That temples page does not exist, or has moved.</p>
  <?= t_tabs('') ?>
  <p style="margin-top:24px"><a class="btn btn-primary" href="<?= e(u('temples/')) ?>">Back to the temples</a></p>
</div>
