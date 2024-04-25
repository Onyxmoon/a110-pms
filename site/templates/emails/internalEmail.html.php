<?php
use Kirby\Toolkit\Html;
?>

Eine neue Bestellung von <?= esc($name) ?> ist eingegangen.

Bestellnummer: <?= Html::a($panelUrl, $orderId) ?>
