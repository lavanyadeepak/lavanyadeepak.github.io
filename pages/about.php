<?php
$meta = [
    'title'       => 'About',
    'description' => 'About Deepak Vasudevan, writing as Lavanya Deepak.',
    'nav'         => 'about',
    'css'         => ['assets/css/profile.css'],
];
$site = site();
$resume = data('resume');
?>
<div class="container page-head">
  <p class="eyebrow">About</p>
  <h1>Deepak Vasudevan</h1>
  <p class="lead">Also known online as <?= e($site['penName']) ?>. <a href="<?= e(u('lavanya')) ?>">Here is why.</a></p>
</div>

<div class="container section">
  <div class="two-col">
    <div class="prose">
      <?php foreach ($site['about'] as $para): ?>
        <p><?= e($para) ?></p>
      <?php endforeach; ?>
      <p><a href="<?= e(u('work')) ?>">See my professional experience &rarr;</a></p>
    </div>
    <div>
      <h2>Education</h2>
      <ul class="plain-list" style="margin-top:16px">
        <?php foreach ($resume['education'] ?? [] as $ed): ?>
          <li>
            <strong><?= e($ed['studyType']) ?></strong>, <?= e($ed['area']) ?><br>
            <span class="muted"><?= e($ed['institution']) ?>, <?= e($ed['startYear']) ?> to <?= e($ed['endYear']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>

      <h2 style="margin-top:40px">Faith</h2>
      <ul class="plain-list" style="margin-top:16px">
        <?php foreach ($site['faith'] as $line): ?>
          <li><?= e($line) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>
