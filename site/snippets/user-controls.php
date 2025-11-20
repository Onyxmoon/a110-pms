<nav class="user">
  <h2 class="sr-only">Benutzerverwaltung</h2>
  <?php if ($user = $kirby->user()): ?>
  <div class="profile">
    <?php if ($avatar = $user->avatar()): ?>
      <img src="<?= $avatar->url() ?>" alt="<?= $user->name() ?>">
    <?php endif ?>
    <span>Moin, <?= $user->name() ?></span>
  </div>
  <?php endif ?>
  <ul>
    <?php if ($user = $kirby->user()): ?>
      <li>
        <a href="<?= url('orders') ?>">Aufträge</a>
      </li>
      <?php if ($user->isAdmin()): ?>
      <li>
        <a href="<?= url('panel') ?>">Panel</a>
      </li>
      <li>
        <a href="<?= url('pickup-scan') ?>">Terminal</a>
      </li>
      <?php endif ?>
      <li>
        <a href="<?= url('logout') ?>">Abmelden</a>
      </li>
    <?php else: ?>
      <li>
        <a href="<?= url('login', ['query' => ['redirect' => $page->id() === 'login' ? $kirby->request()->query()->get('redirect') ?? $site->url() : $page->url()]]) ?>">Anmelden</a>
      </li>
    <?php endif ?>
  </ul>
</nav>
