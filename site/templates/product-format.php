<?php snippet('layout', slots: true) ?>

<?php slot('displayTitle') ?>
  <span><?= $page->parent()->title() ?></span>
  <span class="subtitle"><?= $page->title() ?></span>
<?php endslot() ?>

<?php slot() ?>
  <?php if ($page->info()->isNotEmpty()): ?>
    <div class="intro">
      <?= $page->info()->kt() ?>
    </div>
  <?php endif ?>

  <?php $disabledAttr = $site->disableOrders()->toBool() ? ' disabled' : '' ?>

  <?php if ($success): ?>
    <div class="alert success">
      <p><?= $success ?></p>
    </div>
  <?php else: ?>
    <form action="<?= $page->url() ?>" method="POST" enctype="multipart/form-data">
      <?php
      /** @var Kirby\Cms\Pages */
      $materials = $page->materials()->toPages();
      if ($materials->isNotEmpty()): ?>
      <fieldset>
        <legend>Material</legend>
        <?php foreach ($materials as $material): ?>
        <div class="field field--radio">
          <div class="radio">
            <input type="radio" name="material" id="material-<?= $material->uuid() ?>" value="<?= $material->uuid() ?>" <?= e(isset($data['material']) ? $data['material'] == $material->uuid() : $materials->first() == $material, 'checked') ?> <?= $disabledAttr ?>>
            <div class="radio-indicator"></div>
          </div>
          <label for="material-<?= $material->uuid() ?>">
            <span class="name"><?= $material->publicDesignation()->or($material->designation())->esc() ?> <?= $material->grammageValue() ?> <?= $material->grammageUnit() ?></span>
            <?php if ($material->description()->isNotEmpty()): ?>
            <span class="description"><?= $material->description()->esc() ?></span>
            <?php endif ?>
          </label>
        </div>
        <?php endforeach ?>
      </fieldset>
      <?php endif ?>
      <div class="field">
        <label for="quantity">Menge</label>
        <input type="number" name="quantity" id="quantity" value="<?= isset($data['quantity']) ? esc($data['quantity']) : '1' ?>" min="1" required <?= $disabledAttr ?>>
      </div>
      <div class="field">
        <label for="files">Datei(en)</label>
        <input type="file" name="file[]" id="files" multiple required accept="application/pdf" <?= $disabledAttr ?>>
      </div>
      <div class="field">
        <label for="comment">Kommentar</label>
        <textarea name="comment" id="comment" <?= $disabledAttr ?>><?= isset($data['comment']) ? esc($data['comment']) : null ?></textarea>
      </div>
      <fieldset>
        <legend>Kontakt</legend>
        <div class="field-grid">
          <div class="field">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" required value="<?= isset($data['name']) ? esc($data['name']) : null ?>" autocomplete="name" <?= $disabledAttr ?>>
          </div>
          <div class="field">
            <label for="department">Abteilung</label>
            <input type="text" name="department" id="department" required value="<?= isset($data['department']) ? esc($data['department']) : null ?>" <?= $disabledAttr ?>>
          </div>
          <div class="field">
            <label for="email">E-Mail-Adresse</label>
            <input type="email" name="email" id="email" required value="<?= isset($data['email']) ? esc($data['email']) : null ?>" autocomplete="email" <?= $disabledAttr ?>>
          </div>
          <div class="field field--optional">
            <label for="phone">Telefonnummer</label>
            <input type="tel" name="phone" id="phone" value="<?= isset($data['phone']) ? esc($data['phone']) : null ?>" autocomplete="tel-national" <?= $disabledAttr ?>>
          </div>
          <div class="field">
            <label for="purpose">Verwendungszweck</label>
            <input type="text" name="purpose" id="purpose" required value="<?= isset($data['purpose']) ? esc($data['purpose']) : null ?>" <?= $disabledAttr ?>>
          </div>
        </div>
      </fieldset>
      <div class="alert failure">
        <?php foreach ($alerts as $alertId => $alert) : ?>
        <p><?= $alert ?></p>
        <?php endforeach ?>
      </div>
      <button type="submit" name="submit" value="Submit" <?= $disabledAttr ?>>Jetzt bestellen</button>
    </form>
  <?php endif ?>
<?php endslot() ?>
