<?php if ($site->globalAlert()->isNotEmpty()): ?>
  <aside class="alert">
    <?= $site->globalAlert()->kt() ?>
  </aside>
<?php endif ?>
