<?php if (!$page->client()->toUser()->is($kirby->user())): ?>
  <?php
  $kirby->response()->code(404);
  echo $site->errorPage()->render();
  ?>
<?php else: ?>
  <?php snippet('layout', slots: true) ?>
  <?php snippet('breadcrumbs') ?>

  <h1><?= $page->title() ?></h1>
    <dl class="order-details">
      <div class="order-id">
        <dt>Auftrags-ID</dt>
        <dd><?= $page->title() ?></dd>
      </div>
      <div class="order-status">
        <dt>Status</dt>
        <dd><?= $page->formattedStatus() ?></dd>
      </div>
      <div class="order-timestamp">
        <dt>Auftragszeitpunkt</dt>
        <dd><?= $page->formattedTimestamp() ?></dd>
      </div>
      <div class="order-format">
        <dt>Format</dt>
        <?php  ?>
        <dd><?php if ($format = $page->format()->toPage()): ?><a href="<?= $format->url() ?>"><?= $format->fullName() ?></a><?php else: ?>—<?php endif ?></dd>
      </div>
      <div class="order-material">
        <dt>Material</dt>
        <dd><?php if ($material = $page->material()->toPage()): ?><a href="<?= $material->url() ?>"><?= $material->fullName() ?></a><?php else: ?>—<?php endif ?></dd>
      </div>
      <div class="order-quantity">
        <dt>Menge</dt>
        <dd><?= $page->quantity() ?></dd>
      </div>
      <div class="order-comment">
        <dt>Kommentar</dt>
        <dd><?= $page->comment()->kt() ?></dd>
      </div>
    </dl>
<?php endif ?>
