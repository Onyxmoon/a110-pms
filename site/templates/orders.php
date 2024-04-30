<?php

use Kirby\Cms\Page;

snippet('layout', slots: true) ?>

<?php snippet('breadcrumbs') ?>

<h1><?= $page->title() ?></h1>

<ul class="orders">
  <?php foreach ($page->children()->filter(fn (Page $order) => $order->client()->toUser()?->is($kirby->user()) ?? false)->sortBy('timestamp', 'desc') as $order) : ?>
    <li>
      <dl class="order-details">
        <div class="order-id">
          <dt>Auftrags-ID</dt>
          <dd><a href="<?= $order->url() ?>"><?= $order->title() ?></a></dd>
        </div>
        <div class="order-status">
          <dt>Status</dt>
          <dd><?= $order->formattedStatus() ?></dd>
        </div>
        <div class="order-timestamp">
          <dt>Auftragszeitpunkt</dt>
          <dd><?= $order->formattedTimestamp() ?></dd>
        </div>
      </dl>
    </li>
  <?php endforeach ?>
</ul>
