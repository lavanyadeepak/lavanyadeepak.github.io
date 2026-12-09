<?php
$meta = [
    'title'       => 'Writing',
    'description' => 'Blogs, technical tips and personal writing by Deepak Vasudevan (Lavanya Deepak).',
    'nav'         => 'writing',
    'css'         => ['assets/css/profile.css'],
];
$writing = data('writing');
?>
<div class="container page-head">
  <p class="eyebrow">Writing</p>
  <h1>Notes, tips and stories</h1>
  <p class="lead">Reflections, technical articles and personal stories, mostly under the pen name Lavanya.</p>
</div>

<div class="container section">
  <div class="card-row">
    <div class="card">
      <div class="card-bar"></div>
      <h3>Why &ldquo;Lavanya&rdquo;?</h3>
      <p>The story of a pen name: a college pen-friend, a Sanskrit meaning and a logo.</p>
      <a class="card-link" href="<?= e(u('lavanya')) ?>">Read the story &rarr;</a>
    </div>
    <div class="card" style="display: none;">
      <div class="card-bar"></div>
      <h3>The Digital Diary</h3>
      <p>A personal diary tool I have used for years to record the day-to-day and decide things calmly. It began in ASP and grew into ASP.NET.</p>
    </div>
  </div>
</div>

<div class="container section">
  <div class="two-col">
    <div>
      <div class="section-head"><p class="eyebrow">Blogs</p><h2>Where I write</h2></div>
      <ul class="plain-list">
        <?php foreach ($writing['blogs'] ?? [] as $b): ?>
          <li><a href="<?= e($b['url']) ?>" rel="noopener"><?= e($b['title']) ?></a> <span class="muted">&mdash; <?= e($b['note']) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <div class="section-head"><p class="eyebrow">Technical tips</p><h2>Short PDFs</h2></div>
      <ul class="plain-list">
        <?php foreach ($writing['tips'] ?? [] as $t): ?>
          <li><a href="<?= e(pdf_viewer_url($t['file'], 'writing')) ?>"><?= e($t['title']) ?></a> <span class="muted">(PDF)</span></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>
