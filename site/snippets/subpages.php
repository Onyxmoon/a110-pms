<section class="subpages <?= ($disabled ?? false) ? 'disabled' : '' ?>">
  <?php if (isset($title)): ?>
    <h2 class="sr-only"><?= $title ?></h2>
  <?php endif ?>
  <ul>
    <?php foreach ($pages->sortBy('title', 'asc') as $page): ?>
      <li>
        <a href="<?= $page->url() ?>">
          <h3 class="title"><?= $page->title()->esc() ?>&nbsp;→</h3>
          <?php
          $content = $page->content()->get($field ?? 'description');
          if ($content->isNotEmpty()): ?>
            <span class="description"><?= $content->esc() ?></span>
          <?php endif ?>
        </a>
      </li>
    <?php endforeach ?>
  </ul>
</section>
