<?php
$meta = [
    'title'       => '',
    'description' => $site_desc = site()['description'],
    'nav'         => 'home',
    'css'         => ['assets/css/profile.css'],
];
$projects = array_filter(data('projects')['projects'] ?? [], fn ($p) => !empty($p['featured']));
?>
<div class="container hero">
  <p class="eyebrow"><?= e(site()['name']) ?>, writing as</p>
  <h1><?= e(site()['penName']) ?></h1>
  <p class="lead"><?= e(site()['tagline']) ?></p>
  <div class="btn-row">
    <a class="btn btn-primary" href="<?= e(u('work')) ?>">See my work</a>
    <a class="btn btn-ghost" href="<?= e(u('lavanya')) ?>">Why &ldquo;Lavanya&rdquo;?</a>
  </div>

  <div class="name-strip">
    <div class="label">The name</div>
    <p>A pen name from a college pen-friendship, chosen for what it means in Sanskrit: grace, compassion, elegance. Together with Deepak, it became my logo: LD.</p>
  </div>
</div>

<section class="container section" aria-labelledby="places-h">
  <div class="section-head">
    <p class="eyebrow">Three places</p>
    <h2 id="places-h">One person, three sites</h2>
  </div>
  <div class="card-row">
    <div class="card">
      <div class="card-bar"></div>
      <h3>Work and writing</h3>
      <p>Case studies, a timeline from 1999 onward, technical tips and the Digital Diary.</p>
      <a class="card-link" href="<?= e(u('work')) ?>">Explore &rarr;</a>
    </div>
    <div class="card">
      <div class="card-bar temples"></div>
      <h3>Global Hindu Temple Network</h3>
      <p>Ayyappa and Siva temples, the 108 Divya Desams, prayer hall and chants.</p>
      <a class="card-link temples" href="<?= e(u('temples/')) ?>">Visit the temples &rarr;</a>
    </div>
    <div class="card">
      <div class="card-bar paws"></div>
      <h3>Animal welfare</h3>
      <p>Street dog campaigns, resources and ways to help.</p>
      <a class="card-link paws" href="<?= e(u('paws/')) ?>">Meet the cause &rarr;</a>
    </div>
  </div>
</section>

<section class="container section" aria-labelledby="work-h">
  <div class="section-head">
    <p class="eyebrow">Selected work</p>
    <h2 id="work-h">Things I have built</h2>
  </div>
  <div class="project-list">
    <?php foreach ($projects as $p): ?>
      <div class="project-row<?= !empty($p['placeholder']) ? ' placeholder' : '' ?>">
        <h3><?= e($p['title']) ?></h3>
        <p><?= e($p['summary']) ?></p>
        <div class="stack"><?= e(implode(', ', $p['stack'])) ?></div>
        <?php if (!empty($p['url'])): ?>
          <a href="<?= e($p['url']) ?>" target="_blank" rel="noopener noreferrer">View project</a>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="cta-strip">
    <p>Say hello through the contact form.</p>
    <a class="btn btn-primary" href="<?= e(u('contact')) ?>">Contact</a>
  </div>
</section>
