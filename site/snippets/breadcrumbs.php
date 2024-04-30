<nav class="breadcrumbs">
  <ul>
    <?php foreach ($site->breadcrumb()->slice(0, -1)->notTemplate(['products', 'materials']) as $crumb): ?>
      <li>
        <a href="<?= $crumb->url() ?>"><?= $crumb->title()->esc() ?></a>
      </li>
    <?php endforeach ?>
  </ul>
</nav>
