<nav class="user">
  <h2 class="sr-only">Benutzerverwaltung</h2>
  <ul>
    <?php if ($user = $kirby->user()): ?>
      <li class="profile">
        <?php if ($avatar = $user->avatar()): ?>
          <img src="<?= $avatar->url() ?>" alt="<?= $user->name() ?>">
        <?php endif ?>
        <span>Moin, <?= $user->name() ?></span>
      </li>
      <li>
        <a href="<?= url('logout') ?>">Abmelden</a>
      </li>
    <?php else: ?>
      <li>
        <a href="<?= url('login') ?>">Anmelden</a>
      </li>
    <?php endif ?>
  </ul>
</nav>
