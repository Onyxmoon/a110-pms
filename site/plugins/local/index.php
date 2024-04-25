<?php

use Kirby\Cms\App as Kirby;
use Kirby\Cms\Page;

Kirby::plugin('a110/local', [
	'pagesMethods' => [
		'join' => function (string $separator = ', ', string $field = 'title', bool $reverse = false) {
			$fields = $this->pluck($field);
			if ($reverse) {
				$fields = array_reverse($fields);
			}
			return join($separator, $fields);
		}
	]
]);
