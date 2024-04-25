<?php snippet('layout', slots: true) ?>

<?php snippet('breadcrumbs') ?>

<h1><?= $page->title() ?></h1>

<?php if ($page->description()->isNotEmpty()): ?>
  <div class="intro">
    <?= $page->description()->kt() ?>
  </div>
<?php endif ?>

<?php snippet('subpages', ['pages' => $page->children()->listed(), 'field' => 'info']) ?>
