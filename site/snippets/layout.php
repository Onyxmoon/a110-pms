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
    <nav>
      <ul>
        <?php foreach ($site->children()->template('default') as $page): ?>
        <li>
          <a href="<?= $page->url() ?>">
            <?= $page->title() ?>
          </a>
        </li>
        <?php endforeach ?>
        <li>
          <a href="https://hs-flensburg.de">
            <?php if ($asset = asset('assets/images/logo.svg')): ?>
            <img src="<?= $asset->url() ?>" alt="Hochschule Flensburg">
            <?php else: ?>
            Hochschule Flensburg
            <?php endif ?>
          </a>
        </li>
      </ul>
    </nav>
  </footer>
  <?= js([
    'assets/js/form.js',
    '@auto',
  ]) ?>
</body>
</html>
