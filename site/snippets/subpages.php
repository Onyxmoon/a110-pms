<ul class="pages">
  <?php foreach ($pages as $page): ?>
    <li>
      <a href="<?= $page->url() ?>">
        <span class="title"><?= $page->title()->esc() ?>&nbsp;→</span>
        <?php if ($page->description()->isNotEmpty()): ?>
          <span class="description"><?= $page->description()->esc() ?></span>
        <?php endif ?>
      </a>
    </li>
  <?php endforeach ?>
</ul>
