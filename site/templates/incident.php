<?php if (!$kirby->user() || !$kirby->user()->isAdmin()): ?>
  <?php
  $kirby->response()->code(404);
  echo $site->errorPage()->render();
  ?>
<?php else: ?>
  <?php snippet('layout', slots: true) ?>

  <?php slot('displayTitle') ?>
    <?= $page->publicTitle()->or($page->title())->html() ?>
  <?php endslot() ?>

  <?php slot() ?>
  <div class="incident-details">
    <header class="incident-header">
      <div class="incident-meta">
        <span class="incident-status incident-status--<?= $page->incidentStatus() ?>">
          <?= $page->formattedStatus() ?>
        </span>
        <span class="incident-priority incident-priority--<?= $page->priority() ?>">
          <?= $page->formattedPriority() ?>
        </span>
        <span class="incident-category">
          <?= $page->category()->upper() ?>
        </span>
      </div>
    </header>

    <dl class="incident-info">
      <?php if ($page->publicTitle()->isNotEmpty() && $page->publicTitle()->value() !== $page->title()->value()): ?>
      <div class="incident-public-title">
        <dt>Titel</dt>
        <dd><?= $page->publicTitle()->html() ?></dd>
      </div>
      <?php endif ?>
      
      <div class="incident-created">
        <dt>Erstellt um</dt>
        <dd><?= $page->formattedTimestamp() ?></dd>
      </div>
      
      <?php if ($page->affectedSystems()->isNotEmpty()): ?>
      <div class="incident-systems">
        <dt>Betroffene Systeme</dt>
        <dd>
          <?php 
          $systems = $page->affectedSystems()->split();
          $systemNames = [];
          foreach ($systems as $system) {
            $field = $page->blueprint()->field('affectedSystems');
            $systemNames[] = $field['options'][$system]['text']['de'] ?? $system;
          }
          echo implode(', ', $systemNames);
          ?>
        </dd>
      </div>
      <?php endif ?>

      <div class="incident-last-updated">
        <dt>Letztes Update</dt>
        <dd><?= $page->modified('d.m.Y, H:i') ?> Uhr</dd>
      </div>

      <?php if ($page->assignedTo()->isNotEmpty()): ?>
      <div class="incident-assigned">
        <dt>Zugewiesen an</dt>
        <dd><?= $page->assignedTo()->toUser()->name() ?></dd>
      </div>
      <?php endif ?>

      <?php if ($page->affectedSystems()->isEmpty() && $page->assignedTo()->isEmpty()): ?>
      <div class="incident-category-info">
        <dt>Kategorie</dt>
        <dd>
          <?php 
          $field = $page->blueprint()->field('category');
          echo $field['options'][$page->category()->value()]['text']['de'] ?? $page->category()->upper();
          ?>
        </dd>
      </div>
      <?php endif ?>
    </dl>

    <div class="incident-description">
      <h2>Beschreibung</h2>
      <?= $page->publicDescription()->or($page->description())->kt() ?>
    </div>

    <?php if ($page->internalNotes()->isNotEmpty()): ?>
    <div class="incident-internal-notes">
      <h2>Interne Notizen</h2>
      <?= $page->internalNotes()->kt() ?>
    </div>
    <?php endif ?>
  </div>

  <style>
    .incident-header {
      margin-bottom: 2rem;
      padding-bottom: 1rem;
      border-bottom: 3px solid var(--hsfl-foreground);
    }
    
    .incident-meta {
      margin-top: 0.5rem;
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }
    
    .incident-status, .incident-priority {
      padding: 0.25rem 0.75rem;
      font-size: 0.875rem;
      font-weight: 500;
    }
    
    /* Status-specific colors */
    .incident-status--open { 
      background: var(--hsfl-orange); 
      color: var(--hsfl-white); 
    }
    .incident-status--in-progress { 
      background: var(--hsfl-blue); 
      color: var(--hsfl-white); 
    }
    .incident-status--resolved { 
      background: var(--hsfl-purple); 
      color: var(--hsfl-white); 
    }
    .incident-status--closed { 
      background: var(--hsfl-foreground); 
      color: var(--hsfl-background); 
    }
    
    /* Priority-specific colors */
    .incident-priority--low { 
      background: var(--hsfl-foreground-100); 
      color: var(--hsfl-foreground); 
    }
    .incident-priority--medium { 
      background: var(--hsfl-orange); 
      color: var(--hsfl-white); 
    }
    .incident-priority--high { 
      background: var(--hsfl-pink); 
      color: var(--hsfl-white); 
    }
    .incident-priority--critical { 
      background: var(--hsfl-red); 
      color: var(--hsfl-white); 
    }
    
    .incident-category {
      padding: 0.25rem 0.75rem;
      background: var(--hsfl-foreground);
      color: var(--hsfl-background);
      font-size: 0.875rem;
      font-weight: 500;
    }
    
    .incident-info {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin-bottom: 2rem;
    }
    
    .incident-info dt {
      font-weight: 500;
      color: var(--hsfl-foreground);
      margin-bottom: 0.4rem;
    }
    
    .incident-info dd {
      color: var(--hsfl-foreground);
      margin: 0;
      font-weight: 300;
    }
    
    .incident-description, .incident-internal-notes {
      margin-bottom: 2rem;
    }
    
    .incident-description h2, .incident-internal-notes h2 {
      margin-bottom: 1rem;
      color: var(--hsfl-foreground);
      font-size: 2rem;
      font-weight: 700;
      line-height: 1.3;
    }
    
    .incident-description, .incident-internal-notes {
      color: var(--hsfl-foreground);
    }
    
    .incident-internal-notes {
      padding: 1.125rem 1.225rem;
      background-color: var(--hsfl-warning);
      color: var(--hsfl-white);
      font-size: 1.1rem;
      font-weight: 500;
    }
    
    .incident-internal-notes h2 {
      color: var(--hsfl-white);
      margin-bottom: 1rem;
    }
    
    @media (max-width: 768px) {
      .incident-info {
        grid-template-columns: 1fr;
      }
      
      .incident-meta {
        flex-direction: column;
        gap: 0.5rem;
      }
    }
  </style>
  <?php endslot() ?>
<?php endif ?>