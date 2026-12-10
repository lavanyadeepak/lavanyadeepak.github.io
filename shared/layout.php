<?php
/** @var string $theme */
/** @var array $meta */
/** @var array $site */
/** @var string $content */

$title = $meta['title'] ?? '';
$fullTitle = $title !== '' ? $title . ' | ' . $site['name'] : $site['name'] . ' (' . $site['penName'] . ')';
$description = $meta['description'] ?? $site['description'];
$activeNav = $meta['nav'] ?? '';
$extraCss = $meta['css'] ?? [];
$socialIcons = [
  'x / twitter' => 'x',
  'github' => 'github',
  'linkedin' => 'linkedin',
  'facebook' => 'facebook',
  'instagram' => 'instagram',
  'mastodon' => 'mastodon',
  'tumblr' => 'tumblr',
  'reddit' => 'reddit',
  'pinterest' => 'pinterest',
  'threads' => 'threads',
  'bluesky' => 'bluesky',
  'telegram' => 'telegram',
  'whatsapp' => 'whatsapp',
];
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= e($theme) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($description) ?>">
<meta name="author" content="<?= e($site['name']) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<link rel="icon" type="image/png" href="<?= e(asset('img/ldicon.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600&amp;family=Inter:wght@400;500;600&amp;display=swap">
<link rel="stylesheet" href="<?= e(u('shared/css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(u('shared/css/base.css')) ?>">
<?php foreach ($extraCss as $css): ?>
<link rel="stylesheet" href="<?= e(u($css)) ?>">
<?php endforeach; ?>
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-WTSFCX6G"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header">
  <div class="container header-row">
    <a class="brand" href="<?= e(u()) ?>">
      <span aria-hidden="true"><img src="<?= e(u('assets/img/ldicon.png')) ?>" alt="LD"></span>
      <span class="brand-name"><?= e($site['name']) ?></span>
    </a>
    <nav aria-label="Main">
      <ul class="nav-list">
        <?php foreach ($site['nav'] as $item): ?>
          <li>
            <a href="<?= e(u($item['path'])) ?>"
               class="nav-link<?= ($item['key'] === 'contact') ? ' nav-cta' : '' ?>"
               <?= ($item['key'] === $activeNav) ? 'aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</header>

<main id="main">
<?= $content ?>
</main>

<footer class="site-footer">
  <div class="container footer-row">
    <div>
      <strong><?= e($site['name']) ?></strong> (<?= e($site['penName']) ?>)<br>
      <span class="muted"><?= e($site['location']) ?></span>
    </div>
    <ul class="footer-links">
      <?php foreach ($site['social'] as $s): ?>
        <?php
          $socialLabel = trim($s['label']);
          $socialSlug = $socialIcons[strtolower($socialLabel)] ?? null;
        ?>
        <li>
          <a class="social-link" href="<?= e($s['url']) ?>" rel="me noopener" aria-label="<?= e($socialLabel) ?>" title="<?= e($socialLabel) ?>">
            <?php if ($socialSlug): ?>
              <img src="https://cdn.simpleicons.org/<?= e($socialSlug) ?>" alt="" aria-hidden="true" loading="lazy">
            <?php else: ?>
              <span aria-hidden="true"><?= e(strtoupper(substr($socialLabel, 0, 1))) ?></span>
            <?php endif; ?>
            <span class="visually-hidden"><?= e($socialLabel) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="container footer-note muted">&copy; <?= e(date('Y')) ?> <?= e($site['name']) ?></div>
</footer>
<?php foreach ($meta['js'] ?? [] as $js): ?>
<script src="<?= e(u($js)) ?>" defer></script>
<?php endforeach; ?>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/5cd810bf2846b90c57ae192f/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->

</body>
</html>
