<?php snippet('layout', slots: true) ?>

<h1><?= $page->title() ?></h1>

<?php if ($page->text()->isNotEmpty()): ?>
  <div class="intro">
    <?= $page->text()->kt() ?>
  </div>
<?php endif ?>

<?php snippet('subpages', ['pages' => $site->find('page://ZYeN7IKWBInPBq69')->children()->listed()]) ?>
