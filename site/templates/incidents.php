<?php
use Kirby\Cms\Blueprint;
use Kirby\Exception\NotFoundException;

snippet('layout', slots: true);

// Konstanten
const THREE_DAYS = 3 * 24 * 60 * 60;
const NINETY_DAYS = 90 * 24 * 60 * 60;
const TIMELINE_DAYS = 30;

// Status-Prioritäten für Vergleiche
$statusPriority = [
  'operational' => 0,
  'degraded' => 1,
  'partial-outage' => 2,
  'major-outage' => 3
];

// Hilfsfunktion: Priorität zu Status mappen
function priorityToStatus(string $priority): string {
  return match($priority) {
    'critical' => 'major-outage',
    'high' => 'partial-outage',
    'medium', 'low' => 'degraded',
    default => 'operational'
  };
}

// Hilfsfunktion: Status zu deutschem Label
function statusLabel(string $status): string {
  return match($status) {
    'operational' => 'Verfügbar',
    'degraded' => 'Eingeschränkt',
    'partial-outage' => 'Teilausfall',
    'major-outage' => 'Störung',
    default => 'Unbekannt'
  };
}

// Hilfsfunktion: Incident-Status zu deutschem Label
function incidentStatusLabel(string $status): string {
  return match($status) {
    'open' => 'OFFEN',
    'in-progress' => 'IN BEARBEITUNG',
    'resolved' => 'BEHOBEN',
    'closed' => 'GESCHLOSSEN',
    default => 'OFFEN'
  };
}

// Hilfsfunktion: Priorität zu deutschem Label
function priorityLabel(string $priority): string {
  return match($priority) {
    'critical' => 'KRITISCH',
    'high' => 'HOCH',
    'medium' => 'MITTEL',
    'low' => 'NIEDRIG',
    default => 'UNBEKANNT'
  };
}

// Lade alle verfügbaren Systeme aus dem Blueprint
$allSystems = [];
try {
  $incidentBlueprint = Blueprint::find('pages/incident');
  $affectedSystemsField = $incidentBlueprint['tabs']['incidentOverview']['columns'][0]['sections']['config']['fields']['affectedSystems'] ?? null;

  if ($affectedSystemsField && isset($affectedSystemsField['options'])) {
    foreach ($affectedSystemsField['options'] as $key => $option) {
      $allSystems[$key] = $option['text']['de'] ?? $option['text']['en'] ?? $key;
    }
  }
} catch (NotFoundException $e) {
  error_log('Incident blueprint not found: ' . $e->getMessage());
}

// Aktive Incidents laden (offen, in Bearbeitung + behobene der letzten 3 Tage)
$threeDaysAgo = time() - THREE_DAYS;
$activeIncidents = $page->children()->listed()
  ->filterBy('frontendVisibility', true)
  ->filter(function($incident) use ($threeDaysAgo) {
    $status = $incident->incidentStatus()->value();

    if (!in_array($status, ['closed', 'resolved'])) {
      return true;
    }

    if ($status === 'resolved' &&
        $incident->resolvedAt()->isNotEmpty() &&
        $incident->resolvedAt()->toInt() >= $threeDaysAgo) {
      return true;
    }

    return false;
  })
  ->sortBy('timestamp', 'desc');

// System-Status initialisieren
$systemStatus = [];
foreach ($allSystems as $key => $name) {
  $systemStatus[$key] = [
    'name' => $name,
    'status' => 'operational',
    'incidents' => []
  ];
}

// System-Status basierend auf aktiven Incidents berechnen
foreach ($activeIncidents as $incident) {
  if ($incident->incidentStatus()->value() === 'resolved' ||
      $incident->affectedSystems()->isEmpty()) {
    continue;
  }

  $systems = $incident->affectedSystems()->split();
  foreach ($systems as $system) {
    if (!isset($systemStatus[$system])) {
      continue;
    }

    $systemStatus[$system]['incidents'][] = $incident;

    $newStatus = priorityToStatus($incident->priority()->value());
    $currentPriority = $statusPriority[$systemStatus[$system]['status']];
    $newPriority = $statusPriority[$newStatus];

    if ($newPriority > $currentPriority) {
      $systemStatus[$system]['status'] = $newStatus;
    }
  }
}
?>

<?php slot('displayTitle') ?>Status<?php endslot() ?>

<?php slot() ?>
  <div class="intro">
    <p>Aktuelle Informationen zum Status der Druckmaschinen und Dienstleistungen.</p>
  </div>


  <!-- Service Status Overview -->
  <section class="service-status-overview">
    <h2>Übersicht</h2>

    <div class="status-grid">
      <?php foreach ($systemStatus as $key => $service): ?>
      <div class="status-item status-item--<?= $service['status'] ?>">
        <div class="status-header">
          <h3 class="service-title"><?= $service['name'] ?>&nbsp;→</h3>
          <div class="status-indicator status-indicator--<?= $service['status'] ?>">
            <?= statusLabel($service['status']) ?>
          </div>
        </div>

        <div class="status-timeline">
          <div class="timeline-track">
            <?php
            $today = strtotime('today');
            for ($i = TIMELINE_DAYS - 1; $i >= 0; $i--):
              $dayStart = strtotime("-$i days", $today);
              $dayEnd = $dayStart + 86399;
              $dayStatus = 'operational';

              foreach ($service['incidents'] as $incident):
                $incidentStart = $incident->timestamp()->toInt();
                $incidentEnd = $incident->resolvedAt()->isNotEmpty()
                  ? $incident->resolvedAt()->toInt()
                  : time();

                if ($incidentStart <= $dayEnd && $incidentEnd >= $dayStart):
                  $incidentStatus = priorityToStatus($incident->priority()->value());

                  if ($statusPriority[$incidentStatus] > $statusPriority[$dayStatus]):
                    $dayStatus = $incidentStatus;
                  endif;
                endif;
              endforeach;

              $date = date('d.m', $dayStart);
              echo "<div class=\"timeline-day timeline-day--$dayStatus\" title=\"$date\"></div>";
            endfor;
            ?>
          </div>
        </div>

        <?php if (!empty($service['incidents'])): ?>
        <div class="incident-info">
          <?php foreach ($service['incidents'] as $incident): ?>
          <div class="service-incident">
            <strong><a href="<?= $incident->url() ?>"><?= $incident->publicTitle()->or($incident->title())->html() ?></a></strong>
<!--            <div class="incident-badges">-->
<!--              <span class="incident-priority-badge priority---><?php //= $incident->priority() ?><!--">-->
<!--                --><?php //= priorityLabel($incident->priority()->value()) ?>
<!--              </span>-->
<!--              <span class="incident-status-badge">-->
<!--                --><?php //= incidentStatusLabel($incident->incidentStatus()->value()) ?>
<!--              </span>-->
<!--            </div>-->
            <div class="incident-time">
              Seit <?= date('d.m.Y', $incident->timestamp()->toInt()) ?> um <?= date('H:i', $incident->timestamp()->toInt()) ?> Uhr
              <?php if ($incident->modified() > $incident->timestamp()->toInt()): ?>
              <br>Aktualisiert am <?= $incident->modified('d.m.Y') ?> um <?= $incident->modified('H:i') ?> Uhr
              <?php endif ?>
            </div>
          </div>
          <?php endforeach ?>
        </div>
        <?php endif ?>
      </div>
      <?php endforeach ?>
    </div>
  </section>

  <?php
  // Historische Incidents (letzte 90 Tage, ohne die behobenen der letzten 3 Tage)
  $ninetyDaysAgo = time() - NINETY_DAYS;
  $historicalIncidents = $page->children()->listed()
    ->filterBy('frontendVisibility', true)
    ->filterBy('incidentStatus', 'in', ['resolved', 'closed'])
    ->filter(function($incident) use ($ninetyDaysAgo, $threeDaysAgo) {
      if ($incident->modified() < $ninetyDaysAgo) {
        return false;
      }

      if ($incident->incidentStatus()->value() === 'resolved' &&
          $incident->resolvedAt()->isNotEmpty() &&
          $incident->resolvedAt()->toInt() >= $threeDaysAgo) {
        return false;
      }

      return true;
    })
    ->sortBy('modified', 'desc');
  ?>

  <?php if ($historicalIncidents->count() > 0): ?>
  <h2>Verlauf <span style="font-size: 1rem; font-weight: 300; opacity: 0.7;">(<?= $historicalIncidents->count() ?> in 90 Tagen)</span></h2>

  <ul class="historical-incidents">
    <?php foreach ($historicalIncidents as $incident): ?>
    <li class="priority-<?= $incident->priority() ?>">
      <div class="historical-incident">
        <div>
          <strong><a href="<?= $incident->url() ?>"><?= $incident->publicTitle()->or($incident->title())->html() ?></a></strong>
          <?php if ($incident->affectedSystems()->isNotEmpty()): ?>
            <div class="incident-meta">
              <?php
              $systems = $incident->affectedSystems()->split();
              $systemNames = [];
              foreach ($systems as $system) {
                $field = $incident->blueprint()->field('affectedSystems');
                $systemNames[] = $field['options'][$system]['text']['de'] ?? $system;
              }
              echo implode(', ', $systemNames);
              ?>
            </div>
          <?php endif ?>
        </div>
        <div class="incident-date">Behoben <?= $incident->modified('d.m.Y') ?></div>
      </div>
    </li>
    <?php endforeach ?>
  </ul>
  <?php endif ?>

<?php endslot() ?>
