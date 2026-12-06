<?php
declare(strict_types=1);

// Stub for the Global Hindu Temple Network microsite. Uses the shared layout with the temples accent.
require __DIR__ . '/../shared/bootstrap.php';

$meta = [
    'title'       => 'Global Hindu Temple Network',
    'description' => 'Ayyappa and Siva temples, the 108 Divya Desams, prayer hall and chants.',
    'nav'         => 'temples',
    'css'         => ['assets/css/profile.css'],
];

ob_start();
?>
<div class="container page-head">
  <p class="eyebrow">Global Hindu Temple Network</p>
  <h1>Temples, hymns and pilgrimage</h1>
  <p class="lead">A searchable directory is on its way. It will replace the old PDF lists with a page for every temple.</p>
</div>
<div class="container section">
  <div class="card-row">
    <div class="card"><div class="card-bar temples"></div><h3>Ayyappa</h3><p>Temples, history, rituals, pilgrimages and festivals.</p></div>
    <div class="card"><div class="card-bar temples"></div><h3>Siva temples</h3><p>Prominent temples by region (nadu), with their significance.</p></div>
    <div class="card"><div class="card-bar temples"></div><h3>Divya Desams</h3><p>The 108 abodes of Lord Vishnu praised by the Alvars.</p></div>
    <div class="card"><div class="card-bar temples"></div><h3>Prayer hall</h3><p>Choose a sloka and begin praying.</p></div>
  </div>
</div>
<?php
render_page('temples', $meta, (string) ob_get_clean());
