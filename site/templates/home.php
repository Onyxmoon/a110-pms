<?php snippet('layout', slots: true) ?>

<h1>
  <span><?= $site->title() ?></span>
  <span class="sr-only"><?= $site->claimSeparator() ?></span>
  <span class="subtitle"><?= $site->claim() ?></span>
</h1>

<?php if ($page->text()->isNotEmpty()): ?>
  <div class="intro">
    <?= $page->text()->kt() ?>
  </div>
<?php endif ?>

<?php snippet('subpages', ['pages' => $site->find('page://ZYeN7IKWBInPBq69')->children()->listed()]) ?>
