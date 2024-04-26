<?php snippet('layout', slots: true) ?>

<?php snippet('breadcrumbs') ?>

<h1><?= $page->title() ?></h1>

<?php if ($page->text()->isNotEmpty()): ?>
  <div class="text">
    <?= $page->text()->kt() ?>
  </div>
<?php endif ?>
