<?php
declare(strict_types=1);

// Stub for the animal welfare microsite. Uses the shared layout with the paws accent.
require __DIR__ . '/../shared/bootstrap.php';

$meta = [
    'title'       => 'Animal welfare',
    'description' => 'Street dog welfare: campaigns, resources and ways to help.',
    'nav'         => 'paws',
    'css'         => ['assets/css/profile.css'],
];

ob_start();
?>
<div class="container page-head">
  <p class="eyebrow">Animal welfare</p>
  <h1>For the dogs on our streets</h1>
  <p class="lead">Campaigns, resources and ways to help. This site is being built.</p>
</div>
<div class="container section">
  <div class="card-row">
    <div class="card"><div class="card-bar paws"></div><h3>Campaigns</h3><p>Active campaigns and how to support them.</p></div>
    <div class="card"><div class="card-bar paws"></div><h3>Resources</h3><p>Feeding, vets, adoption and legal help.</p></div>
    <div class="card"><div class="card-bar paws"></div><h3>Get involved</h3><p>Report a case or volunteer.</p></div>
  </div>
</div>
<?php
render_page('paws', $meta, (string) ob_get_clean());
