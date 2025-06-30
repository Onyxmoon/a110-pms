<?php
if ($site->globalAlert()->isNotEmpty()):
  $colorMap = [
    '#000000' => 'black',
    '#2c2f88' => 'blue',
    '#6b3e91' => 'purple',
    '#a35494' => 'pinple',
    '#d35378' => 'pink',
    '#ec6707' => 'orange',
    '#e30613' => 'red',
    '#aaddf9' => 'lightblue',
  ];

  $selectedColor = strtolower($site->globalAlertBackgroundColor()->value());
  $colorClass = $colorMap[$selectedColor] ?? 'warning';
  ?>

  <aside class="alert alert--<?= $colorClass ?>">
    <?= $site->globalAlert()->kt() ?>
  </aside>
<?php endif ?>