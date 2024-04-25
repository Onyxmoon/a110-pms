<?php
use Kirby\Toolkit\Html;
?>

<p>Ein neuer Druckauftrag von <?= esc($name) ?> ist eingegangen.</p>

<p>Auftragsnummer: <?= Html::a($panelUrl, $orderId) ?></p>
