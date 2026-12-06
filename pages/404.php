<?php
$meta = [
    'title'       => 'Page not found',
    'description' => 'That page does not exist.',
    'css'         => ['assets/css/profile.css'],
];
?>
<div class="container page-head">
  <p class="eyebrow">404</p>
  <h1>Page not found</h1>
  <p class="lead">That page does not exist, or has moved.</p>
  <p><a class="btn btn-primary" href="<?= e(u()) ?>">Back to home</a></p>
</div>
