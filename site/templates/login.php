<?php snippet('layout', slots: true) ?>

<h1><?= $page->title() ?></h1>

<div class="form-wrapper">
  <form action="<?= $page->url() ?>" method="POST">
    <div class="field">
      <label for="email">E-Mail-Adresse</label>
      <input type="email" name="email" id="email" value="<?= isset($data['email']) ? esc($data['email']) : '' ?>" required>
    </div>
    <div class="field">
      <label for="password">Passwort</label>
      <input type="password" name="password" id="password" required>
    </div>
    <button type="submit" name="submit" value="Submit">Anmelden</button>
  </form>
</div>
