<nav class="breadcrumbs">
  <ul>
    <?php foreach ($site->breadcrumb()->slice(2, -1)->prepend($site->homePage()) as $crumb): ?>
      <li>
        <a href="<?= $crumb->url() ?>"><?= $crumb->title()->esc() ?></a>
      </li>
    <?php endforeach ?>
  </ul>
</nav>
