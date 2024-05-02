<?php snippet('layout', slots: true) ?>

<?php if ($page->text()->isNotEmpty()): ?>
  <div class="text">
    <?= $page->text()->kt() ?>
  </div>
<?php endif ?>
