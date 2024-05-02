<?php snippet('layout', slots: true) ?>

<?php if ($page->description()->isNotEmpty()): ?>
  <div class="intro">
    <?= $page->description()->kt() ?>
  </div>
<?php endif ?>

<?php snippet('subpages', ['title' => 'Formate', 'pages' => $page->children()->listed(), 'field' => 'info']) ?>
