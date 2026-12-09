<?php
$meta = [
    'title'       => 'Contact',
    'description' => 'Get in touch with Deepak Vasudevan (Lavanya Deepak).',
    'nav'         => 'contact',
    'css'         => ['assets/css/profile.css'],
];
$site = site();
$endpoint = $site['contact_endpoint'] ?? '';
$isPlaceholder = str_contains($endpoint, 'REPLACE_WITH');
?>
<div class="container page-head">
  <p class="eyebrow">Contact</p>
  <h1>Say hello</h1>
  <p class="lead">Use the form and I will get back to you. No email address is published on this site, on purpose.</p>
</div>

<div class="container section">
  <?php if ($isPlaceholder): ?>
    <p class="dev-note"><strong>Setup needed:</strong> create a free form at formspree.io and paste its URL into <code>contact_endpoint</code> in <code>data/site.json</code>. Until then this form will not send.</p>
    <br>
  <?php endif; ?>

  <form class="form" action="<?= e($endpoint) ?>" method="POST">
    <div class="field">
      <label for="name">Name</label>
      <input id="name" name="name" type="text" autocomplete="name" required>
    </div>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" autocomplete="email" required>
    </div>
    <div class="field">
      <label for="message">Message</label>
      <textarea id="message" name="message" required></textarea>
    </div>
    <div class="hp" aria-hidden="true">
      <label for="_gotcha">Leave this empty</label>
      <input id="_gotcha" name="_gotcha" type="text" tabindex="-1" autocomplete="off">
    </div>
    <div><button class="btn btn-primary" type="submit">Send message</button></div>
    <p class="form-note">Elsewhere: <?php foreach ($site['social'] as $i => $s): ?><?= $i ? ', ' : '' ?><a href="<?= e($s['url']) ?>" rel="me noopener"><?= e($s['label']) ?></a><?php endforeach; ?>.</p>
  </form>
</div>
