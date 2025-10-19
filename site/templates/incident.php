<?php
use Kirby\Cms\Blueprint;

// Öffentlich sichtbar wenn frontendVisibility aktiviert ist
if (!$page->frontendVisibility()->toBool() && (!$kirby->user() || !$kirby->user()->isAdmin())) {
  $kirby->response()->code(404);
  echo $site->errorPage()->render();
  return;
}

// Helper-Funktionen
function priorityLabel(string $priority): string {
  return match($priority) {
    'critical' => 'KRITISCH',
    'high' => 'HOCH',
    'medium' => 'MITTEL',
    'low' => 'NIEDRIG',
    default => 'UNBEKANNT'
  };
}

function incidentStatusLabel(string $status): string {
  return match($status) {
    'open' => 'OFFEN',
    'in-progress' => 'IN BEARBEITUNG',
    'resolved' => 'BEHOBEN',
    'closed' => 'GESCHLOSSEN',
    default => 'OFFEN'
  };
}

snippet('layout', slots: true);

// Lade verfügbare Systeme aus Blueprint für Mapping
$incidentBlueprint = Blueprint::find('pages/incident');
$affectedSystemsField = $incidentBlueprint['tabs']['incidentOverview']['columns'][0]['sections']['config']['fields']['affectedSystems'] ?? null;
$allSystems = [];
if ($affectedSystemsField && isset($affectedSystemsField['options'])) {
  foreach ($affectedSystemsField['options'] as $key => $option) {
    $allSystems[$key] = $option['text']['de'] ?? $option['text']['en'] ?? $key;
  }
}
?>

<?php slot('displayTitle') ?>Status<?php endslot() ?>

<?php slot() ?>
<article class="incident-detail priority-<?= $page->priority() ?>">
  <header class="incident-detail-header">
    <div class="incident-detail-meta">
      <?= priorityLabel($page->priority()->value()) ?> → <?= incidentStatusLabel($page->incidentStatus()->value()) ?>
    </div>

    <h1><?= $page->publicTitle()->or($page->title())->html() ?></h1>

    <?php if ($page->affectedSystems()->isNotEmpty()): ?>
    <div class="incident-detail-systems">
      <?php
      $systems = $page->affectedSystems()->split();
      $systemNames = [];
      foreach ($systems as $system) {
        $systemNames[] = $allSystems[$system] ?? $system;
      }
      echo implode(', ', $systemNames);
      ?>
    </div>
    <?php endif ?>

    <div class="incident-detail-timestamp">
      Seit <?= date('d.m.Y', $page->timestamp()->toInt()) ?> um <?= date('H:i', $page->timestamp()->toInt()) ?> Uhr
      <?php if ($page->modified() > $page->timestamp()->toInt()): ?>
      • Aktualisiert am <?= $page->modified('d.m.Y') ?> um <?= $page->modified('H:i') ?> Uhr
      <?php endif ?>
    </div>
  </header>

  <?php if ($page->publicDescription()->or($page->description())->isNotEmpty()): ?>
  <section class="incident-detail-description">
    <?= $page->publicDescription()->or($page->description())->kt() ?>
  </section>
  <?php endif ?>

  <?php if ($kirby->user() && $kirby->user()->isAdmin() && $page->internalNotes()->isNotEmpty()): ?>
  <aside class="incident-detail-internal">
    <h2>Interne Notizen</h2>
    <?= $page->internalNotes()->kt() ?>
  </aside>
  <?php endif ?>
</article>
<?php endslot() ?>