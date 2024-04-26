<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($site->homePage()->is($page), $site->fullTitle(), $page->title()->esc() . ' | ' . $site->fullTitle()) ?></title>
  <?= css(['assets/css/styles.css', '@auto']) ?>
  <?= $slots->head() ?>
</head>
<body>
  <main>
    <?= $slots->default() ?>
  </main>
  <footer>
    <?php if ($asset = asset('assets/images/logo.svg')): ?>
      <img src="<?= $asset->url() ?>" alt="Hochschule Flensburg">
    <?php endif ?>
  </footer>
  <?= js([
    'assets/js/form.js',
    '@auto',
  ]) ?>
</body>
</html>
