<p>Moin <?= esc($name) ?>,</p>

<?php if($newStatus === 'pending' && $oldStatus !== 'cancelled'): ?>
  <p>Der Druckauftrag <?= $orderId ?> wurde zurückgestellt. Dies kann auf Wunsch oder organisatorischen Gründen geschehen. Wir werden uns in Kürze melden.</p>
<?php elseif($newStatus === 'pending'): ?>
  <p>Der Druckauftrag <?= $orderId ?> wurde wieder geöffnet. Wir werden uns in Kürze melden.</p>
<?php elseif($newStatus === 'inProgress' && $oldStatus !== 'cancelled'): ?>
  <p>Der Druckauftrag <?= $orderId ?> wird produziert. Wir werden uns melden sobald er abgeschlossen und abholbereit ist.</p>
<?php elseif($newStatus === 'ready' && $oldStatus !== 'cancelled'): ?>
  <p>Der Druckauftrag <?= $orderId ?> wurde abgeschlossen und ist abholbereit. Eine Abholung kann normalerweise Donnerstags zwischen 12 Uhr und 17 Uhr erfolgen. Bitte beachte evtl. abweichende Informationen auf unserer <a href="https://a-110">Website</a>.</p>
<?php elseif($newStatus === 'collected' && $oldStatus !== 'cancelled'): ?>
  <p>Der Druckauftrag <?= $orderId ?> wurde erfolgreich abgeholt. Wir freuen uns auf ein nächstes Mal.</p>
<?php elseif($newStatus === 'cancelled') : ?>
  <p>Der Druckauftrag <?= $orderId ?> wurde storniert. Dies kann auf Wunsch oder organisatorischen Gründen geschehen.</p>
<?php else: ?>
  <p>Der Druckauftrag <?= $orderId ?> wurde geändert.</p>
<?php endif; ?>
<p>Weitere Informationen zum Auftrag können <a href="<?= esc($orderURL) ?>">im Auftragssystem</a> eingesehen werden.</p>

<p>Herzliche Grüße<br/>
Das A110-Team</p>
