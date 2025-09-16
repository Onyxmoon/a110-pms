<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" media="(prefers-color-scheme: light)" content="white" />
  <meta name="theme-color" media="(prefers-color-scheme: dark)" content="black" />
  <title><?= e($site->homePage()->is($page), $site->fullTitle(), $page->title()->esc() . ' | ' . $site->fullTitle()) ?></title>
  <?= css(['assets/css/styles.css', '@auto']) ?>
  <?= $slots->head() ?>
</head>
<body>
  <div class="full-height">
    <main>
      <?php snippet('user-controls') ?>
      <?php if (!$page->isHomePage()): ?>
      <?php snippet('breadcrumbs') ?>
      <?php endif ?>
      <h1><?= $slots->displayTitle() ?? $page->title()->esc() ?></h1>
      <?php snippet('global-alert') ?>
      <?php snippet('incident-banner') ?>
      <?= $slots->default() ?>
    </main>
    <footer>
      <section class="kirby">
        <div class="text">
          <?= $site->kirbySponsorText()->kt() ?>
        </div>
        <?php if ($file = $site->kirbySponsorLogo()->toFile()): ?>
        <img src="<?= $file->url() ?>" alt="Kirby CMS">
        <?php endif ?>
      </section>
      <nav>
        <ul>
          <?php foreach ($site->children()->template('default') as $page): ?>
          <li>
            <a href="<?= $page->url() ?>">
              <span><?= $page->title() ?></span>
            </a>
          </li>
          <?php endforeach ?>
          <li>
            <a href="https://hs-flensburg.de">
              <?php if ($asset = asset('assets/images/logo.svg')): ?>
              <img src="<?= $asset->url() ?>" alt="Hochschule Flensburg">
              <?php else: ?>
              <span>Hochschule Flensburg</span>
              <?php endif ?>
            </a>
          </li>
        </ul>
      </nav>
      <?= snippet('debugbar') ?>
    </footer>
  </div>
  <?= js([
    'assets/js/form.js',
    '@auto',
  ]) ?>
</body>
</html>
