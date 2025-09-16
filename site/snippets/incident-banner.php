<?php
// Get critical incidents that should be visible in frontend
$criticalIncidents = site()->find('incidents')?->children()->listed()
  ->filterBy('frontendVisibility', true)
  ->filterBy('priority', 'critical')
  ->filterBy('incidentStatus', 'not in', ['closed', 'resolved']);

if ($criticalIncidents && $criticalIncidents->count() > 0):
?>
<aside class="alert alert--red incident-banner">
  <div class="incident-banner-content">
    <div class="incident-banner-text">
      <strong class="incident-banner-title">Druckservice gestört</strong>
      <?php if ($criticalIncidents->count() === 1): ?>
        <?php $incident = $criticalIncidents->first(); ?>
        <span class="incident-banner-subtitle"><?= $incident->publicTitle()->or($incident->title())->html() ?></span>
        <?php if ($incident->publicDescription()->isNotEmpty()): ?>
          <span class="incident-banner-description"><?= $incident->publicDescription()->excerpt(120) ?></span>
        <?php endif ?>
        <span class="incident-banner-meta">
          Status: <?= $incident->formattedStatus() ?> • Gemeldet: <?= $incident->formattedTimestamp() ?>
        </span>
      <?php else: ?>
        <span class="incident-banner-subtitle"><?= $criticalIncidents->count() ?> Services betroffen</span>
        <span class="incident-banner-description">Mehrere kritische Störungen beeinträchtigen den Druckbetrieb.</span>
      <?php endif ?>
    </div>
    <a href="<?= site()->find('incidents')->url() ?>" class="incident-banner-link">Details anzeigen</a>
  </div>
</aside>

<style>
  .incident-banner .incident-banner-content {
    position: relative;
  }
  
  .incident-banner-text {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }
  
  .incident-banner-title {
    font-size: 1.25rem;
    font-weight: 800;
    color: inherit;
    margin: 0;
  }
  
  .incident-banner-subtitle {
    font-size: 1.1rem;
    font-weight: 500;
    color: inherit;
    line-height: 1.3;
  }
  
  .incident-banner-description {
    font-size: 1rem;
    font-weight: 300;
    color: inherit;
    line-height: 1.4;
    opacity: 0.9;
  }
  
  .incident-banner-meta {
    font-size: 0.875rem;
    font-weight: 300;
    color: inherit;
    opacity: 0.8;
    margin-top: 0.25rem;
  }
  
  .incident-banner-link {
    position: absolute;
    bottom: 0;
    right: 0;
    color: inherit;
    text-decoration: underline;
    font-size: 0.875rem;
    font-weight: 400;
    opacity: 0.8;
  }
  
  .incident-banner-link:hover {
    opacity: 1;
    text-decoration: underline;
  }
  
  @media (max-width: 768px) {
    .incident-banner-link {
      position: static;
      display: block;
      margin-top: 1rem;
      text-align: left;
    }
  }
</style>
<?php endif ?>

<?php
// Also check for high-priority incidents for a less prominent banner
$highIncidents = site()->find('incidents')?->children()->listed()
  ->filterBy('frontendVisibility', true)
  ->filterBy('priority', 'high')
  ->filterBy('incidentStatus', 'not in', ['closed', 'resolved']);

if ($highIncidents && $highIncidents->count() > 0 && (!$criticalIncidents || $criticalIncidents->count() === 0)):
?>
<aside class="alert alert--orange incident-banner">
  <div class="incident-banner-content">
    <div class="incident-banner-text">
      <strong class="incident-banner-title">Wartungsarbeiten</strong>
      <?php if ($highIncidents->count() === 1): ?>
        <?php $incident = $highIncidents->first(); ?>
        <span class="incident-banner-subtitle"><?= $incident->publicTitle()->or($incident->title())->html() ?></span>
        <?php if ($incident->publicDescription()->isNotEmpty()): ?>
          <span class="incident-banner-description"><?= $incident->publicDescription()->excerpt(120) ?></span>
        <?php endif ?>
        <span class="incident-banner-meta">
          Status: <?= $incident->formattedStatus() ?> • Seit: <?= $incident->formattedTimestamp() ?>
        </span>
      <?php else: ?>
        <span class="incident-banner-subtitle">Eingeschränkte Verfügbarkeit</span>
        <span class="incident-banner-description">Mehrere Wartungsarbeiten können die Verfügbarkeit beeinträchtigen.</span>
      <?php endif ?>
    </div>
    <a href="<?= site()->find('incidents')->url() ?>" class="incident-banner-link">Details anzeigen</a>
  </div>
</aside>
<?php endif ?>