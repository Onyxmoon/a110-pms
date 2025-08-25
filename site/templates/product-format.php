<?php
use Kirby\Cms\Blueprint;
use Kirby\Cms\Page;
use Kirby\Cms\PageBlueprint;

snippet('layout', slots: true) ?>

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
            <label for="organizationalType">Kontext</label>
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
          
          <script>
          // Order contexts data for JavaScript
          const orderContextsData = <?php
          $contextData = [];
          $orderContexts = $site->orderContexts()->toStructure();
          
          if ($orderContexts && $orderContexts->isNotEmpty()) {
            foreach ($orderContexts as $contextItem) {
              $areas = $contextItem->area();
              $areasArray = [];
              
              // Convert areas to simple array
              if ($areas) {
                if (method_exists($areas, 'toArray')) {
                  $areasArray = $areas->toArray();
                } elseif (is_array($areas)) {
                  $areasArray = $areas;
                } else {
                  // Try to iterate - this should work for Kirby entries field
                  try {
                    $areasArray = [];
                    foreach ($areas as $area) {
                      $areasArray[] = (string) $area;
                    }
                  } catch (Exception $e) {
                    // If all fails, treat as string
                    $areasArray = [(string) $areas];
                  }
                }
              }
              
              $contextData[] = [
                'context' => $contextItem->context()->value(),
                'areas' => $areasArray,
                'allowOther' => $contextItem->allowother()->toBool()
              ];
            }
          }
          
          echo json_encode($contextData);
          ?>;
          
          document.addEventListener('DOMContentLoaded', function() {
            const contextSelect = document.getElementById('organizationalType');
            const areaSelect = document.getElementById('organizationalUnit');
            const customAreaInput = document.getElementById('organizationalUnitCustom');
            
            // Function to populate areas based on selected context
            function populateAreas(selectedContext) {
              const contextData = orderContextsData.find(c => c.context === selectedContext);
              
              // Clear area select
              areaSelect.innerHTML = '<option value="" disabled>Bitte auswählen</option>';
              
              if (contextData && contextData.areas) {
                // Handle the areas - they might be in contextData.areas.area format
                let areasToAdd = contextData.areas;
                if (contextData.areas.area && Array.isArray(contextData.areas.area)) {
                  areasToAdd = contextData.areas.area;
                } else if (Array.isArray(contextData.areas)) {
                  areasToAdd = contextData.areas;
                }
                
                // Add regular areas
                if (Array.isArray(areasToAdd)) {
                  areasToAdd.forEach(function(area) {
                    const option = document.createElement('option');
                    option.value = area;
                    option.textContent = area;
                    areaSelect.appendChild(option);
                  });
                }
                
                // Add "Other" option if allowed
                if (contextData.allowOther === true || contextData.allowOther === 'true') {
                  const otherOption = document.createElement('option');
                  otherOption.value = 'other';
                  otherOption.textContent = 'Andere';
                  areaSelect.appendChild(otherOption);
                }
                
                areaSelect.disabled = false;
              } else {
                areaSelect.innerHTML = '<option value="" disabled>Bitte Kontext auswählen</option>';
                areaSelect.disabled = true;
              }
              
              // Hide custom input and reset its value
              customAreaInput.style.display = 'none';
              customAreaInput.value = '';
              customAreaInput.required = false;
            }
            
            // Handle context selection change
            contextSelect.addEventListener('change', function() {
              populateAreas(this.value);
            });
            
            // Handle area selection change
            areaSelect.addEventListener('change', function() {
              if (this.value === 'other') {
                customAreaInput.style.display = 'block';
                customAreaInput.required = true;
                customAreaInput.focus();
              } else {
                customAreaInput.style.display = 'none';
                customAreaInput.value = '';
                customAreaInput.required = false;
              }
            });
            
            // Initialize on page load - populate areas if context is already selected
            if (contextSelect.value) {
              populateAreas(contextSelect.value);
            }
            
            // Initialize on page load if data exists
            <?php if (isset($data['organizationalType']) && isset($data['organizationalUnit'])): ?>
            const initialContext = '<?= esc($data['organizationalType']) ?>';
            const initialArea = '<?= esc($data['organizationalUnit']) ?>';
            
            if (initialContext) {
              // Populate areas for the initial context
              populateAreas(initialContext);
              
              // Select the correct area after a short delay
              setTimeout(function() {
                const contextData = orderContextsData.find(c => c.context === initialContext);
                if (contextData) {
                  // Handle the areas - they might be in contextData.areas.area format
                  let areasToCheck = contextData.areas;
                  if (contextData.areas.area && Array.isArray(contextData.areas.area)) {
                    areasToCheck = contextData.areas.area;
                  } else if (Array.isArray(contextData.areas)) {
                    areasToCheck = contextData.areas;
                  }
                  
                  if (Array.isArray(areasToCheck) && areasToCheck.includes(initialArea)) {
                    areaSelect.value = initialArea;
                  } else if (contextData.allowOther && initialArea) {
                    areaSelect.value = 'other';
                    areaSelect.dispatchEvent(new Event('change'));
                    customAreaInput.value = initialArea;
                  }
                }
              }, 50);
            }
            <?php endif ?>
          });
          
          // Form submission handler to merge custom area value
          document.querySelector('form').addEventListener('submit', function(e) {
            const areaSelect = document.getElementById('organizationalUnit');
            const customAreaInput = document.getElementById('organizationalUnitCustom');
            
            if (areaSelect.value === 'other' && customAreaInput.value.trim()) {
              // Create a hidden input with the custom value
              const hiddenInput = document.createElement('input');
              hiddenInput.type = 'hidden';
              hiddenInput.name = 'organizationalUnit';
              hiddenInput.value = customAreaInput.value.trim();
              this.appendChild(hiddenInput);
              
              // Remove the name from the select to avoid conflicts
              areaSelect.name = '';
            }
          });
          </script>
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
<?php endslot() ?>
