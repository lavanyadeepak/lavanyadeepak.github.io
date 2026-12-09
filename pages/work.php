<?php
$meta = [
    'title'       => 'Work',
    'description' => 'Experience, skills and projects of Deepak Vasudevan: 20+ years in Microsoft and open-source stacks.',
    'nav'         => 'work',
    'css'         => ['assets/css/profile.css'],
];
$resume   = data('resume');
$projects = data('projects')['projects'] ?? [];
$work     = $resume['work'] ?? [];
$recent   = array_slice($work, 0, 8);
$older    = array_slice($work, 8);

/** Render one timeline entry. */
$renderRole = function (array $w, bool $placeholder = false) {
    $dates = $placeholder ? 'June 2025 to Present' : month_year($w['startDate'] ?? null) . ' to ' . month_year($w['endDate'] ?? null);
    ?>
    <li<?= $placeholder ? ' class="placeholder"' : '' ?>>
      <div class="when"><?= e($dates) ?></div>
      <h3><?= e($w['position']) ?></h3>
      <p class="where"><?= e($w['name']) ?><?= !empty($w['location']) ? ' | ' . e($w['location']) : '' ?></p>
      <?php if (!empty($w['summary'])): ?><p class="summary"><?= e($w['summary']) ?></p><?php endif; ?>
      <?php if (!empty($w['highlights'])): ?>
        <ul class="chips">
          <?php foreach ($w['highlights'] as $h): ?><li class="chip"><?= e($h) ?></li><?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </li>
    <?php
};
?>
<div class="container page-head">
  <p class="eyebrow">Work</p>
  <h1>Experience and projects</h1>
  <p class="lead"><?= e($resume['basics']['summary'] ?? '') ?></p>
  <div class="btn-row" style="margin-top:24px">
    <a class="btn btn-primary" href="<?= e(pdf_viewer_url('downloads/resume.pdf', 'work')) ?>">Resume (PDF)</a>
    <a class="btn btn-ghost" href="<?= e(asset('downloads/resume.docx')) ?>">Resume (Word)</a>
  </div>
</div>

<section class="container section" aria-labelledby="proj-h">
  <div class="section-head"><p class="eyebrow">Projects</p><h2 id="proj-h">Case studies</h2></div>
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
</section>

<section class="container section" aria-labelledby="exp-h">
  <div class="section-head"><p class="eyebrow">Experience</p><h2 id="exp-h">Timeline</h2></div>
  <ol class="timeline">
    <?php if (!empty($resume['current'])) { $renderRole($resume['current'], !empty($resume['current']['placeholder'])); } ?>
    <?php foreach ($recent as $w) { $renderRole($w); } ?>
  </ol>
  <?php if ($older): ?>
    <details class="older">
      <summary>Earlier roles (<?= count($older) ?>)</summary>
      <ol class="timeline">
        <?php foreach ($older as $w) { $renderRole($w); } ?>
      </ol>
    </details>
  <?php endif; ?>
</section>

<section class="container section" aria-labelledby="skills-h">
  <div class="section-head"><p class="eyebrow">Skills</p><h2 id="skills-h">Tools of the trade</h2></div>
  <div class="skill-grid">
    <?php foreach ($resume['skills'] ?? [] as $group): ?>
      <div class="skill-group">
        <h3><?= e($group['name']) ?></h3>
        <ul class="chips">
          <?php foreach ($group['keywords'] as $k): ?><li class="chip"><?= e(trim($k)) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="container section" aria-labelledby="hl-h">
  <div class="two-col">
    <div>
      <div class="section-head"><p class="eyebrow">Highlights</p><h2 id="hl-h">What I bring</h2></div>
      <ul class="plain-list">
        <?php foreach ($resume['highlights'] ?? [] as $h): ?><li><?= e($h) ?></li><?php endforeach; ?>
      </ul>
    </div>
    <div>
      <div class="section-head"><p class="eyebrow">Recognition</p><h2>Awards</h2></div>
      <ul class="plain-list">
        <?php foreach ($resume['awards'] ?? [] as $a): ?><li><?= e($a['title']) ?> <span class="muted">(<?= e($a['awarder']) ?>)</span></li><?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
