<?php snippet('layout', slots: true) ?>

<?php snippet('breadcrumbs') ?>

<h1><?= $page->title() ?></h1>

<?php if ($page->text()->isNotEmpty()): ?>
  <div class="intro">
    <?= $page->text()->kt() ?>
  </div>
<?php endif ?>

<div class="form-wrapper">
  <form action="<?= $page->url() ?>" method="POST">
    <div class="field">
      <label for="username">Benutzerkennung</label>
      <input type="text" name="username" id="username" value="<?= isset($data['username']) ? esc($data['username']) : '' ?>" required autocomplete="username">
    </div>
    <div class="field">
      <label for="password">Passwort</label>
      <input type="password" name="password" id="password" required autocomplete="current-password">
    </div>
    <div class="field field--checkbox">
      <div class="checkbox">
        <input type="checkbox" name="long" id="long">
        <div class="checkbox-indicator"></div>
      </div>
      <label for="long">Angemeldet bleiben</label>
    </div>
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <button type="submit" name="login" value="login">Anmelden</button>
  </form>
</div>
