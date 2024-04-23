<?php snippet('layout', slots: true) ?>

<h1><?= $page->title() ?></h1>

<?php snippet('subpages', ['pages' => $site->find('page://ZYeN7IKWBInPBq69')->children()->listed()]) ?>
