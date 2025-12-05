<?php
use Kirby\Cms\Blueprint;
use Kirby\Cms\Page;
use Kirby\Cms\PageBlueprint;

snippet('layout', slots: true) ?>

<?php slot('head') ?>
<?php endslot() ?>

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
      $orderBlueprint = new PageBlueprint(array_merge(Blueprint::find('pages/order'), ['model' => new Page(['slug' => ''])]));
      /** @var Kirby\Cms\Pages */
      $materials = $page->materials()->toPages();
      if ($materials->isNotEmpty()): ?>
      <fieldset>
        <legend>Material</legend>
        <?php foreach ($materials as $material): ?>
        <div class="field field--radio">
          <div class="radio">
            <input type="radio" name="material" id="material-<?= $material->uuid() ?>" value="<?= $material->uuid() ?>" <?= e(($data['material'] ?? $materials->first()?->uuid()->toString()) === $material->uuid()->toString(), 'checked') ?> <?= $disabledAttr ?>>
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
        <label for="quantity">Auflage</label>
        <input type="number" name="quantity" id="quantity" value="<?= isset($data['quantity']) ? esc($data['quantity']) : '1' ?>" min="1" required <?= $disabledAttr ?>>
      </div>
      <?php if ($page->dimensioningEnabled()->toBool()): ?>
      <fieldset>
        <legend>Bemaßung</legend>
        <div class="field-grid">
          <div class="field">
            <label for="dimensioningX">Breite <?php if ($page->dimensioningUnit()->isNotEmpty()): ?>(<?= $page->dimensioningUnit() ?>)<?php endif ?></label>
            <input type="number" name="dimensioningX" id="dimensioningX" 
                   value="<?= isset($data['dimensioningX']) ? esc($data['dimensioningX']) : ($page->dimensioningX()->isNotEmpty() ? $page->dimensioningX() : '') ?>" 
                   step="0.01" min="0" required 
                   <?= $page->dimensioningFixed()->toBool() && $page->dimensioningX()->isNotEmpty() ? 'readonly' : '' ?> 
                   <?= $disabledAttr ?>>
          </div>
          <div class="field">
            <label for="dimensioningY">Höhe <?php if ($page->dimensioningUnit()->isNotEmpty()): ?>(<?= $page->dimensioningUnit() ?>)<?php endif ?></label>
            <input type="number" name="dimensioningY" id="dimensioningY" 
                   value="<?= isset($data['dimensioningY']) ? esc($data['dimensioningY']) : ($page->dimensioningY()->isNotEmpty() ? $page->dimensioningY() : '') ?>" 
                   step="0.01" min="0" required 
                   <?= $page->dimensioningFixed()->toBool() && $page->dimensioningY()->isNotEmpty() ? 'readonly' : '' ?> 
                   <?= $disabledAttr ?>>
          </div>
        </div>
      </fieldset>
      <?php endif ?>
      <div class="field">
        <label for="files">Datei(en)</label>
        <?php if ($page->printDataInstructions()->isNotEmpty()): ?>
        <div class="instructions"><?= $page->printDataInstructions()->kt() ?></div>
        <?php endif ?>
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
            <input type="text" name="name" id="name" required value="<?= $kirby->user()->name() ?>" autocomplete="name" disabled>
          </div>
          <div class="field">
            <label for="email">E-Mail-Adresse</label>
            <input type="email" name="email" id="email" required value="<?= $kirby->user()->email() ?>" autocomplete="email" disabled>
          </div>
          <div class="field field--optional">
            <label for="phone">Telefonnummer <span class="optional">(optional)</span></label>
            <input type="tel" name="phone" id="phone" value="<?= isset($data['phone']) ? esc($data['phone']) : null ?>" autocomplete="tel-national" <?= $disabledAttr ?>>
          </div>
          <div class="field">
            <label for="purpose">Verwendungszweck</label>
            <input type="text" name="purpose" id="purpose" required value="<?= isset($data['purpose']) ? esc($data['purpose']) : null ?>" <?= $disabledAttr ?>>
          </div>
          <div class="field">
            <label for="organizationalType">Kontext des Auftrags</label>
            <div class="select-wrapper">
              <select name="organizationalType" id="organizationalType" required <?= $disabledAttr ?>>
                <option value="" disabled>Bitte auswählen</option>
                <?php 
                $orderContexts = $site->orderContexts()->toStructure();
                foreach ($orderContexts as $contextItem): ?>
                <option value="<?= $contextItem->context()->esc() ?>" <?= e(isset($data['organizationalType']) && $data['organizationalType'] == $contextItem->context()->value(), ' selected') ?>><?= $contextItem->context()->esc() ?></option>
                <?php endforeach ?>
              </select>
            </div>
          </div>
          <div class="field">
            <label for="organizationalUnit">Bereich</label>
            <div class="select-wrapper">
              <select name="organizationalUnit" id="organizationalUnit" required <?= $disabledAttr ?>>
                <option value="" disabled>Bitte Kontext auswählen</option>
              </select>
            </div>
            <input type="text" name="organizationalUnitCustom" id="organizationalUnitCustom" placeholder="Bitte spezifizieren..." style="display: none; margin-top: 0.5rem;" value="" <?= $disabledAttr ?>>
          </div>
          
          <?php snippet('order-context-data', compact('data')) ?>
        </div>
      </fieldset>
      <div class="field field--checkbox">
        <div class="checkbox">
          <input type="checkbox" name="save-contact-information" id="save-contact-information">
          <div class="checkbox-indicator"></div>
        </div>
        <label for="save-contact-information">Kontaktinformationen für den nächsten Auftrag speichern</label>
      </div>
      <?php if (!empty($alerts)): ?>
      <div class="alert failure">
        <?php foreach ($alerts as $alertId => $alert) : ?>
        <p><?= $alert ?></p>
        <?php endforeach ?>
      </div>
      <?php endif ?>
      <button type="submit" name="submit" value="Submit" <?= $disabledAttr ?>>Jetzt bestellen</button>
    </form>
  <?php endif ?>
  
  <?php snippet('local-filepond') ?>
<?php endslot() ?>
