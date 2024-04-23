<?php snippet('layout', slots: true) ?>

<?php snippet('breadcrumbs') ?>

<h1><?= $page->title() ?></h1>

<?php snippet('subpages', ['pages' => $page->children()->listed()]) ?>
