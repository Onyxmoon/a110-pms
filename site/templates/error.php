<?php snippet('layout', slots: true) ?>

<?php snippet('breadcrumbs') ?>

<h1><?= $page->title() ?></h1>

<div class="text">
  <?php switch ($kirby->response()->code()) {
    case '404':
      echo kirbytext('Die angeforderte Seite konnte nicht gefunden werden.');
      break;
    case '403':
      echo kirbytext('Sie haben keine Berechtigung, die angeforderte Seite zu öffnen.');
      break;
    default:
      echo $page->text()->kt();
  } ?>
</div>
