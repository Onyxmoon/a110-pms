<?php
use Kirby\Toolkit\Html;
?>

<p>Eine neue Bestellung von <?= esc($name) ?> ist eingegangen.</p>

<p>Bestellnummer: <?= Html::a($panelUrl, $orderId) ?></p>
