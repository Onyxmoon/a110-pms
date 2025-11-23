<?php

use A110\OrderHistory\OrderHistoryTracker;
use Kirby\Cms\Page;

@include_once __DIR__ . '/vendor/autoload.php';

Kirby::plugin('a110/local-order-history', [
    'hooks' => [
        'page.update:after' => function (Page $newPage, Page $oldPage) {
            OrderHistoryTracker::track($newPage, $oldPage);
        }
    ]
]);