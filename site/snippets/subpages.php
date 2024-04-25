<ul class="pages">
  <?php foreach ($pages->sortBy('title', 'asc') as $page): ?>
    <li>
      <a href="<?= $page->url() ?>">
        <span class="title"><?= $page->title()->esc() ?>&nbsp;→</span>
        <?php
        $content = $page->content()->get($field ?? 'description');
        if ($content->isNotEmpty()): ?>
          <span class="description"><?= $content->esc() ?></span>
        <?php endif ?>
      </a>
    </li>
  <?php endforeach ?>
</ul>
