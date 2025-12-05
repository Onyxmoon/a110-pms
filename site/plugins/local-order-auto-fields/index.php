<?php

use A110\OrderAutoFields\OrderFieldAutoSetter;
use Kirby\Cms\Page;

@include_once __DIR__ . '/vendor/autoload.php';

Kirby::plugin('a110/local-order-auto-fields', [
    'hooks' => [
        'page.update:after' => function (Page $newPage, Page $oldPage) {
            OrderFieldAutoSetter::setProcessedByOnStatusChange($newPage, $oldPage);
        }
    ]
]);