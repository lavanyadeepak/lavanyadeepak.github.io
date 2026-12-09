<?php
/** @var array $category */
/** @var array $chants */
$meta['title'] = $category['name'] . ' | Chanting';
$meta['description'] = 'Chants for ' . $category['name'] . ': press play to listen.';
$authenticated = chant_is_authenticated();
?>
<div class="container page-head">
  <?= t_crumbs(['Temples' => 'temples/', 'Chanting' => 'temples/chanting', $category['name'] => null]) ?>
  <p class="eyebrow">Chanting</p>
  <h1><?= e($category['name']) ?></h1>
  <div class="chant-auth">
    <?php if ($authenticated): ?>
      <span class="muted">Authenticated</span>
      <form method="post" class="inline-form">
        <input type="hidden" name="auth_action" value="logout">
        <input type="hidden" name="csrf" value="<?= e(chant_csrf_token()) ?>">
        <button type="submit" class="text-button">Sign out</button>
      </form>
    <?php else: ?>
      <button type="button" class="text-button" onclick="document.getElementById('chant-auth-dialog').showModal()">Authentication</button>
    <?php endif; ?>
  </div>
  <?= t_tabs('chanting') ?>
</div>

<?php if (!$authenticated): ?>
<dialog id="chant-auth-dialog" class="auth-dialog"<?= $authError !== '' ? ' open' : '' ?>>
  <form method="post">
    <h2>Authentication</h2>
    <p class="muted">Sign in to listen to authorized recordings.</p>
    <?php if ($authError !== ''): ?><p class="auth-error" role="alert"><?= e($authError) ?></p><?php endif; ?>
    <label>Username <input name="username" autocomplete="username" required></label>
    <label>Password <input type="password" name="password" autocomplete="current-password" required></label>
    <input type="hidden" name="csrf" value="<?= e(chant_csrf_token()) ?>">
    <div class="dialog-actions"><button type="submit">Sign in</button><button type="button" class="text-button" onclick="this.closest('dialog').close()">Cancel</button></div>
  </form>
</dialog>
<?php endif; ?>

<section class="container section">
  <ul class="chant-list">
    <?php foreach ($chants as $c): ?>
      <li class="chant">
        <h3><?= e($c['name']) ?></h3>
        <?php if ($c['origin']): ?><p class="muted"><?= e($c['origin']) ?></p><?php endif; ?>
        <?php if (($c['authorization'] ?? 'no') === 'yes' && !$authenticated): ?>
          <p class="muted">Authentication required to listen.</p>
        <?php else: ?>
          <audio controls preload="none" src="<?= e($c['url']) ?>">
            <a href="<?= e($c['url']) ?>">Listen to <?= e($c['name']) ?></a>
          </audio>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <p><a href="<?= e(u('temples/chanting')) ?>">&larr; All categories</a></p>
</section>
