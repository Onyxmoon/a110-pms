<?php snippet('layout', slots: true) ?>

<?php slot('displayTitle') ?>
  <?= $site->fullTitle() ?>
<?php endslot() ?>

<?php slot() ?>
  <?php if ($page->text()->isNotEmpty()): ?>
    <div class="intro">
      <?= $page->text()->kt() ?>
    </div>
  <?php endif ?>

  <?php snippet('subpages', ['title' => 'Produktkategorien', 'pages' => $site->find('page://ZYeN7IKWBInPBq69')->children()->listed(), 'disabled' => $site->disableOrders()->toBool(false)]) ?>
<?php endslot() ?>
