<?php use Kirby\Cms\Blueprint;
use Kirby\Exception\NotFoundException;

snippet('layout', slots: true) ?>

<?php slot('displayTitle') ?>
  Status
<?php endslot() ?>

<?php slot() ?>
  <div class="intro">
    <p>Aktuelle Informationen zum Status der Druckmaschinen und Dienstleistungen.</p>
  </div>

  <?php
  // Aktive Incidents (nicht geschlossen, nicht behoben) + behobene der letzten 3 Tage
  $threeDaysAgo = time() - (3 * 24 * 60 * 60);
  $activeIncidents = $page->children()->listed()
    ->filterBy('frontendVisibility', true)
    ->filter(function($incident) use ($threeDaysAgo) {
      $status = $incident->incidentStatus()->value();

      // Immer zeigen: nicht geschlossen und nicht behoben
      if (!in_array($status, ['closed', 'resolved'])) {
        return true;
      }

      // Behobene Incidents der letzten 3 Tage zeigen
      if ($status === 'resolved' && $incident->resolvedAt()->isNotEmpty() && $incident->resolvedAt()->toTimestamp() >= $threeDaysAgo) {
        return true;
      }

      return false;
    })
    ->sortBy('timestamp', 'desc');
  ?>

  <!-- Service Status Grid -->
  <?php
  // Hole das Blueprint für einzelne Incidents (nicht die Übersichtsseite)
  try {
    $incidentBlueprint = Blueprint::find('pages/incident');
  } catch (NotFoundException $e) {
    error_log($e);
  }

  $allSystems = [];

  if (isset($incidentBlueprint['tabs']['incidentOverview']['columns'][0]['sections']['config']['fields']['affectedSystems']['options'])) {
    foreach ($incidentBlueprint['tabs']['incidentOverview']['columns'][0]['sections']['config']['fields']['affectedSystems']['options'] as $key => $option) {
      $allSystems[$key] = $option['text']['de'] ?? $option['text']['en'] ?? $key;
    }
  }

  $systemStatus = [];
  foreach ($allSystems as $key => $name) {
    $systemStatus[$key] = [
      'name' => $name,
      'status' => 'operational', // default
      'incidents' => [], // Array aller aktiven Incidents für dieses System
      'allIncidents' => [] // Alle Incidents (inkl. behobene) für Timeline
    ];
  }

  // Setze Status basierend auf aktiven Incidents (höchste Priorität gewinnt)
  $statusPriority = [
    'operational' => 0,
    'degraded' => 1,
    'partial-outage' => 2,
    'major-outage' => 3
  ];

  foreach ($activeIncidents as $incident) {
    // Nur nicht-behobene Incidents beeinflussen den Service-Status
    if ($incident->incidentStatus()->value() !== 'resolved' && $incident->affectedSystems()->isNotEmpty()) {
      $systems = $incident->affectedSystems()->split();
      foreach ($systems as $system) {
        if (isset($systemStatus[$system])) {
          // Incident zu diesem System hinzufügen
          $systemStatus[$system]['incidents'][] = $incident;

          $newStatus = match($incident->priority()->value()) {
            'critical' => 'major-outage',
            'high' => 'partial-outage',
            'medium' => 'degraded',
            'low' => 'degraded',
            default => 'operational'
          };

          // Nur überschreiben wenn der neue Status eine höhere Priorität hat
          $currentPriority = $statusPriority[$systemStatus[$system]['status']];
          $newPriority = $statusPriority[$newStatus];

          if ($newPriority > $currentPriority) {
            $systemStatus[$system]['status'] = $newStatus;
          }
        }
      }
    }
  }
  ?>


  <!-- Service Status Overview -->
  <section class="service-status-overview">
    <h2>Übersicht</h2>

    <div class="status-grid">
      <?php foreach ($systemStatus as $key => $service): ?>
      <div class="status-item status-item--<?= $service['status'] ?>">
        <div class="status-header">
          <h3 class="service-title"><?= $service['name'] ?>&nbsp;→</h3>
          <div class="status-indicator status-indicator--<?= $service['status'] ?>">
            <?= match($service['status']) {
              'operational' => 'Verfügbar',
              'degraded' => 'Eingeschränkt',
              'partial-outage' => 'Teilausfall',
              'major-outage' => 'Störung',
              default => 'Unbekannt'
            } ?>
          </div>
        </div>

        <!-- Status-Timeline als horizontale Quadrate -->
        <div class="status-timeline">
          <div class="timeline-track">
            <?php
            // Generiere 30-Tage Timeline basierend auf tatsächlichen Incident-Daten
            $today = strtotime('today');
            for ($i = 29; $i >= 0; $i--) {
              $dayStart = strtotime("-$i days", $today);
              $dayEnd = $dayStart + 86399; // 23:59:59 am selben Tag
              $dayStatus = 'operational';

              // Prüfe alle Incidents dieses spezifischen Systems
              foreach ($service['incidents'] as $incident) {
                $incidentStart = $incident->timestamp()->toInt();
                $incidentEnd = $incident->resolvedAt()->isNotEmpty()
                  ? $incident->resolvedAt()->toInt()
                  : time(); // Wenn nicht behoben, bis jetzt

                 //Debug: Nur für Großformatdruck
                 if ($key === 'large-format') {
                   echo "<!-- Day $i: " . date('Y-m-d H:i', $dayStart) . " to " . date('Y-m-d H:i', $dayEnd) . " -->";
                   echo "<!-- Incident: " . date('Y-m-d H:i', $incidentStart) . " to " . date('Y-m-d H:i', $incidentEnd) . " -->";
                 }

                // Wenn der Incident an diesem Tag aktiv war
                if ($incidentStart <= $dayEnd && $incidentEnd >= $dayStart) {
                  $incidentStatus = match($incident->priority()->value()) {
                    'critical' => 'major-outage',
                    'high' => 'partial-outage',
                    'medium' => 'degraded',
                    'low' => 'degraded',
                    default => 'operational'
                  };

                  // Höchste Priorität gewinnt
                  if ($statusPriority[$incidentStatus] > $statusPriority[$dayStatus]) {
                    $dayStatus = $incidentStatus;
                  }
                }
              }

              $date = date('d.m', $dayStart);
              echo "<div class=\"timeline-day timeline-day--$dayStatus\" title=\"$date\"></div>";
            }
            ?>
          </div>
        </div>

        <?php if (!empty($service['incidents'])): ?>
        <div class="incident-info">
          <?php foreach ($service['incidents'] as $incident): ?>
          <div class="service-incident">
            <strong><a href="<?= $incident->url() ?>"><?= $incident->publicTitle()->or($incident->title())->html() ?></a></strong>
            <span class="incident-time">Seit <?= $incident->formattedTimestamp() ?></span>
          </div>
          <?php endforeach ?>
        </div>
        <?php endif ?>
      </div>
      <?php endforeach ?>
    </div>
  </section>

  <!-- Aktive Störungen (alle) -->
  <?php if ($activeIncidents->count() > 0): ?>
  <h2>Aktive Störungen <span style="font-size: 1rem; font-weight: 300; opacity: 0.7;">(<?= $activeIncidents->count() ?> offen)</span></h2>

  <ul class="active-incidents">
    <?php foreach ($activeIncidents as $incident): ?>
    <li class="priority-<?= $incident->priority() ?>">
      <div class="active-incident">
        <div class="incident-header">
          <div class="incident-priority-badge priority-<?= $incident->priority() ?>">
            <?= match($incident->priority()->value()) {
              'critical' => 'KRITISCH',
              'high' => 'HOCH',
              'medium' => 'MITTEL',
              'low' => 'NIEDRIG',
              default => 'UNBEKANNT'
            } ?>
          </div>
          <div class="incident-status-badge">
            <?= match($incident->incidentStatus()->value()) {
              'investigating' => 'UNTERSUCHEN',
              'identified' => 'IDENTIFIZIERT',
              'monitoring' => 'ÜBERWACHUNG',
              'resolved' => 'BEHOBEN',
              default => 'OFFEN'
            } ?>
          </div>
        </div>

        <div class="incident-main">
          <strong><a href="<?= $incident->url() ?>"><?= $incident->publicTitle()->or($incident->title())->html() ?></a></strong>

          <?php if ($incident->description()->isNotEmpty()): ?>
            <div class="incident-description">
              <?= $incident->description()->excerpt(200) ?>
            </div>
          <?php endif ?>

          <div class="incident-meta">
            <?php if ($incident->affectedSystems()->isNotEmpty()): ?>
              <div class="incident-systems">
                <strong>Betroffene Systeme:</strong>
                <?php
                $systems = $incident->affectedSystems()->split();
                $systemNames = [];
                foreach ($systems as $system) {
                  $systemNames[] = $allSystems[$system] ?? $system;
                }
                echo implode(', ', $systemNames);
                ?>
              </div>
            <?php endif ?>

            <div class="incident-timing">
              <strong>Gemeldet:</strong> <?= $incident->timestamp()->toDate('d.m.Y H:i') ?>
              <?php if ($incident->modified() > $incident->timestamp()->toTimestamp()): ?>
                • <strong>Aktualisiert:</strong> <?= $incident->modified('d.m.Y H:i') ?>
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </li>
    <?php endforeach ?>
  </ul>
  <?php endif ?>

  <!-- Historische Incidents (letzte 90 Tage, ohne die behobenen der letzten 3 Tage) -->
  <?php
  $ninetyDaysAgo = time() - (90 * 24 * 60 * 60);
  $historicalIncidents = $page->children()->listed()
    ->filterBy('frontendVisibility', true)
    ->filterBy('incidentStatus', 'in', ['resolved', 'closed'])
    ->filter(function($incident) use ($ninetyDaysAgo, $threeDaysAgo) {
      // Nur zeigen wenn älter als 90 Tage aber nicht in den letzten 3 Tagen behoben
      if ($incident->modified() < $ninetyDaysAgo) return false;

      // Behobene der letzten 3 Tage werden oben bei "Aktive Störungen" gezeigt
      if ($incident->incidentStatus()->value() === 'resolved' && $incident->resolvedAt()->isNotEmpty() && $incident->resolvedAt()->toTimestamp() >= $threeDaysAgo) {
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
