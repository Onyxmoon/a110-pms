<?php

use Kirby\Cms\App as Kirby;
use Kirby\Cms\Pages;
use Kirby\Cms\User;
use Kirby\Filesystem\F;

Kirby::plugin('a110/local-panel', [
	'components' => [
		'css' => function (Kirby $kirby, string $url) {
			$urlArr = parse_url($url);
			$file = $kirby->roots()->index() . '/' .  $urlArr['path'] . ($urlArr['query'] ?? '');
			return dirname($url) . '/' . F::name($url) . '.css?v=' . filemtime($file);
		},
		'js'  => function (Kirby $kirby, string $url) {
			$file = $kirby->roots()->index() . '/' . $url;
			return dirname($url) . '/' . F::name($url) . '.js?v=' . filemtime($file);
		}
	]
]);
