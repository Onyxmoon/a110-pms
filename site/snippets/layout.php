<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page->title()->esc() ?> | <?= $site->title()->esc() ?></title>
  <?= css(['assets/css/styles.css', '@auto']) ?>
  <?= $slots->head() ?>
</head>
<body>
  <?= $slots->default() ?>
  <?= js([
    'assets/js/form.js',
    '@auto',
  ]) ?>
</body>
</html>
