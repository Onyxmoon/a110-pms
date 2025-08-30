<?php if (!$page->belongsToUser() && !$kirby->user()->isAdmin()): ?>
  <?php
  $kirby->response()->code(404);
  echo $site->errorPage()->render();
  ?>
<?php else: ?>
  <?php snippet('layout', slots: true) ?>

  <?php if (get('cancelled') === '1'): ?>
    <aside class="alert alert--black">
      Der Auftrag wurde erfolgreich storniert.
    </aside>
  <?php endif ?>

  <?php if (isset($error) && $error): ?>
    <aside class="alert alert--red">
      <?= $error ?>
    </aside>
  <?php endif ?>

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
        <dt>Auflage</dt>
        <dd><?= $page->quantity() ?></dd>
      </div>
      <?php if ($page->dimensioningX()->isNotEmpty() || $page->dimensioningY()->isNotEmpty()): ?>
      <div class="order-dimensions">
        <dt>Bemaßung</dt>
        <dd>
          <?php if ($page->dimensioningX()->isNotEmpty()): ?>
            Breite: <?= $page->dimensioningX() ?><?php if ($page->dimensioningUnit()->isNotEmpty()): ?> <?= $page->dimensioningUnit() ?><?php endif ?>
          <?php endif ?>
          <?php if ($page->dimensioningY()->isNotEmpty()): ?>
            <?php if ($page->dimensioningX()->isNotEmpty()): ?>, <?php endif ?>
            Höhe: <?= $page->dimensioningY() ?><?php if ($page->dimensioningUnit()->isNotEmpty()): ?> <?= $page->dimensioningUnit() ?><?php endif ?>
          <?php endif ?>
        </dd>
      </div>
      <?php endif ?>
      <div class="order-comment">
        <dt>Kommentar</dt>
        <dd><?= $page->comment()->kt() ?></dd>
      </div>
      <div class="order-files">
        <dt>Dateien</dt>
        <?php foreach ($page->files()->template('upload') as $file):
        /** @var Kirby\Cms\File $file */
        $fileNameInfo = pathinfo($file->filename());
        ?>
          <dd>
            <a href="<?= $file->url() ?>">
              <?= $fileNameInfo['filename'] ?? 'Unbenannt' ?>
              <span class="ext">
                <?= isset($fileNameInfo['extension']) ? '.' . $fileNameInfo['extension'] : '' ?>
            </span>
            </a>
          </dd>
        <?php endforeach ?>
      </div>
    </dl>

    <?php 
    $orderStatus = $page->orderStatus()->value();
    $canView = $page->belongsToUser() || $kirby->user()->isAdmin();
    $showButton = $canView && !in_array($orderStatus, ['collected', 'cancelled']);
    $buttonEnabled = $orderStatus === 'pending';
    ?>
    <?php if ($showButton): ?>
    <div class="order-actions">
      <form method="post" action="<?= $page->url() ?>" onsubmit="return confirm('Möchten Sie diesen Auftrag wirklich stornieren? Diese Aktion kann nicht rückgängig gemacht werden.')">
        <input type="hidden" name="action" value="cancel-order">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">
        <button type="submit" <?= $buttonEnabled ? '' : 'disabled title="Der Auftrag ist bereits in Produktion und kann daher nicht storniert werden."' ?>>
          Auftrag stornieren
        </button>
      </form>
    </div>
    <?php endif ?>
<?php endif ?>
