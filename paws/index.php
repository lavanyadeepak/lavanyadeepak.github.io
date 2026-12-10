<?php
declare(strict_types=1);

/**
 * Router for the animal welfare microsite.
 *   /paws/                home
 *   /paws/<page>          campaigns | resources | report | get-involved (defined in data/paws.json)
 * Add or rename pages by editing data/paws.json; no code change is needed.
 */
require __DIR__ . '/../shared/bootstrap.php';

$turnstileSiteKey   = "1x00000000000000000000AA";
$turnstileSecretKey = "1x0000000000000000000000000000000AA"; 

$turnstileConfigured = $turnstileSiteKey !== '';

$d       = data('paws');
$pages   = $d['pages'] ?? [];
$section = preg_replace('/[^a-z0-9-]/', '', strtolower((string) ($_GET['section'] ?? ''))) ?? '';
$cities  = $d['cities'] ?? [];
$cityKey = preg_replace('/[^a-z0-9-]/', '', strtolower((string) ($_GET['city'] ?? ($d['default_city'] ?? '')))) ?? '';
$lat = filter_var($_GET['lat'] ?? null, FILTER_VALIDATE_FLOAT);
$lng = filter_var($_GET['lng'] ?? null, FILTER_VALIDATE_FLOAT);

// Resolve browser GPS on the server against the configured city radii.
if ($lat !== false && $lat !== null && $lng !== false && $lng !== null) {
    $nearest = null;
    $nearestDistance = INF;
    foreach ($cities as $candidate) {
        if (!isset($candidate['latitude'], $candidate['longitude'])) {
            continue;
        }
        $latDelta = deg2rad((float) $candidate['latitude'] - $lat);
        $lngDelta = deg2rad((float) $candidate['longitude'] - $lng);
        $a = sin($latDelta / 2) ** 2 + cos(deg2rad($lat)) * cos(deg2rad((float) $candidate['latitude'])) * sin($lngDelta / 2) ** 2;
        $distance = 6371 * 2 * atan2(sqrt($a), sqrt(1 - $a));
        if ($distance < $nearestDistance && $distance <= (float) ($candidate['radius_km'] ?? 50)) {
            $nearest = $candidate;
            $nearestDistance = $distance;
        }
    }
    if ($nearest !== null) {
        $cityKey = (string) $nearest['key'];
    }
}
$city = null;
foreach ($cities as $candidate) {
    if (($candidate['key'] ?? '') === $cityKey) {
        $city = $candidate;
        break;
    }
}
if ($city === null && $cities !== []) {
    $city = $cities[0];
    $cityKey = (string) ($city['key'] ?? '');
}

$meta = [
    'nav' => 'paws',
    'css' => ['assets/css/profile.css', 'assets/css/microsite.css', 'assets/css/paws.css'],
];

$current = null;
foreach ($pages as $p) {
    if ($p['key'] === $section) {
        $current = $p;
    }
}

if ($section !== '' && $current === null) {
    http_response_code(404);
}

/** Tabs for the four pages. */
$tabs = function (string $active) use ($pages): string {
    $html = '<nav class="tabs" aria-label="Animal welfare sections"><ul>';
    foreach ($pages as $p) {
        $cur = $p['key'] === $active ? ' aria-current="page"' : '';
        $html .= '<li><a href="' . e(u('paws/' . $p['key'])) . '"' . $cur . '>' . e($p['title']) . '</a></li>';
    }
    return $html . '</ul></nav>';
};

$citySelector = function () use ($cities, $cityKey): string {
    $html = '<div class="paws-location" data-city-selector><label for="pawsCity">Showing information for</label><select id="pawsCity" name="city">';
    foreach ($cities as $candidate) {
        $key = (string) ($candidate['key'] ?? '');
        $name = (string) ($candidate['name'] ?? $key);
        $html .= '<option value="' . e($key) . '"' . ($key === $cityKey ? ' selected' : '') . '>' . e($name) . '</option>';
    }
    return $html . '</select><button type="button" class="paws-btn paws-btn-outline" data-detect-location>Use my location</button><span class="paws-location-status" data-location-status aria-live="polite"></span></div>';
};

ob_start();
if ($section === '') {
    $meta['title'] = 'Animal welfare';
    $meta['description'] = 'Street dog welfare: campaigns, resources and ways to help.';
    ?>
    <div class="container page-head">
      <p class="eyebrow">Animal welfare</p>
      <h1>For the dogs on our streets</h1>
      <p class="lead">Campaigns, resources and ways to help. This site is being built, one page at a time.</p>
      <?= $tabs('') ?>
    </div>
    <section class="container section">
      <div class="card-row">
        <?php foreach ($pages as $p): ?>
          <a class="card card-tile" href="<?= e(u('paws/' . $p['key'])) ?>">
            <div class="card-bar paws"></div>
            <h3><?= e($p['title']) ?></h3>
            <p><?= e($p['lead']) ?></p>
            <span class="card-meta">Coming soon</span>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
} elseif ($current === null) {
    $meta['title'] = 'Page not found';
    ?>
    <div class="container page-head">
      <p class="eyebrow">404</p>
      <h1>Page not found</h1>
      <p class="lead">That page does not exist, or has moved.</p>
      <?= $tabs('') ?>
      <p style="margin-top:24px"><a class="btn btn-primary" href="<?= e(u('paws/')) ?>">Back to animal welfare</a></p>
    </div>
    <?php
} else {
    $meta['title'] = $current['title'] . ' | Animal welfare';
    $meta['description'] = $current['lead'];
    ?>
    <div class="container page-head">
      <p class="crumbs"><a href="<?= e(u('paws/')) ?>">Animal welfare</a> <span aria-hidden="true">/</span> <span aria-current="page"><?= e($current['title']) ?></span></p>
      <p class="eyebrow">Animal welfare</p>
      <h1><?= e($current['title']) ?></h1>
      <p class="lead"><?= e($current['lead']) ?></p>
      <?= $tabs($current['key']) ?>
    </div>
    <?php if ($section === 'resources' && $city !== null): ?>
      <section class="container section paws-container">
        <?= $citySelector() ?>
        <div class="paws-pills" role="tablist" aria-label="Filter resources">
          <button class="paws-pill active" type="button" data-filter="all">All resources</button>
          <?php foreach ($city['resources'] as $resource): ?><button class="paws-pill" type="button" data-filter="<?= e($resource['category']) ?>"><?= e($resource['label']) ?></button><?php endforeach; ?>
        </div>
        <div class="paws-grid" id="resourceGrid">
          <?php foreach ($city['resources'] as $resource): ?>
            <article class="paws-card" data-category="<?= e($resource['category']) ?>">
              <span class="paws-tag"><?= e($resource['label']) ?></span>
              <h3><?= e($resource['title']) ?></h3>
              <ul><?php foreach ($resource['items'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php elseif ($section === 'report' && $city !== null): ?>
      <section class="container section paws-container">
        <?= $citySelector() ?>
        <div class="paws-emergency"><h2>Life-threatening emergency? Call first</h2><p>If an animal is bleeding heavily, hit by a vehicle, or unconscious, call a local emergency contact before filling in the form.</p><div class="paws-actions"><?php foreach ($city['emergency'] as $contact): ?><a href="tel:<?= e($contact['phone']) ?>" class="paws-btn"><?= e($contact['label']) ?> (<?= e($contact['phone']) ?>)</a><?php endforeach; ?></div></div>
        <div class="paws-grid">
          <div class="paws-card"><span class="paws-tag">Before you report</span><h3>What to note down</h3><ul class="paws-checklist"><li>Exact location, landmark, and a map pin.</li><li>Visible condition: bleeding, limping, wound, or trapped.</li><li>Temperament: approachable, scared, or defensive.</li><li>Photo or short video if safe.</li><li>Stay nearby if it is safe to do so.</li></ul><h3>Who to contact</h3><ul><?php foreach ($city['report']['contacts'] as $contact): ?><li><?= e($contact) ?></li><?php endforeach; ?></ul></div>
          <section class="paws-card"><span class="paws-tag">Rescue alert</span><h3>Generate a report</h3><p>We do not store this form. Your report is sent to the configured Telegram channel.</p><form id="caseReportForm" method="post"><input type="hidden" name="region" id="caseRegion"><div class="paws-form-group"><label for="caseArea">Area and exact landmark *</label><input id="caseArea" name="location" required placeholder="e.g. Camp Road Junction, Selaiyur"></div><div class="paws-form-group"><label for="caseUrgency">Urgency level *</label><select id="caseUrgency" name="urgency"><option>Critical (accident / heavy bleeding)</option><option>Urgent (maggot wound / severe limp)</option><option>Moderate (skin issue / malnourished)</option><option>ABC / sterilisation request</option></select></div><div class="paws-form-group"><label for="caseDetails">Condition and description *</label><textarea id="caseDetails" name="description" rows="4" required placeholder="Colour, size, injury details, and temperament"></textarea></div><div class="paws-form-group"><label for="reporterContact">Your name and phone *</label><input id="reporterContact" name="contact" required placeholder="So the rescue team can coordinate"></div><?php if ($turnstileSiteKey !== ''): ?><div class="cf-turnstile" data-sitekey="<?= e($turnstileSiteKey) ?>"></div><?php else: ?><p class="paws-form-status">Turnstile is not configured. Please set TURNSTILE_SITE_KEY.</p><?php endif; ?><button type="submit" class="paws-btn"<?= !$turnstileConfigured ? ' disabled' : '' ?>>Send alert to Telegram</button><p class="paws-form-status" id="caseReportStatus" aria-live="polite"></p></form><script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script></section>
        </div>
      </section>
    <?php else: ?>
      <section class="container section"><div class="placeholder-box"><p class="eyebrow">Coming soon</p><h2>This page is being prepared</h2><p class="muted">Planned for this page:</p><ul class="plain-list"><?php foreach ($current['planned'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul><p style="margin-top:24px"><a class="btn btn-ghost" href="<?= e(u('contact')) ?>">Get in touch meanwhile</a></p></div></section>
    <?php endif; ?>
    <?php
}
$meta['js'][] = 'assets/js/paws.js';
render_page('paws', $meta, (string) ob_get_clean());
