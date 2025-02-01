<?php

use Kirby\Cms\App as Kirby;
use Kirby\Cms\Pages;
use Kirby\Cms\User;
use Kirby\Filesystem\F;

Kirby::plugin('a110/local', [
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
	],
	'siteMethods' => [
		'fullTitle' => function () {
			return $this->title() . ' ' . $this->claimSeparator() . ' ' . $this->claim();
		},
        'ordersByCurrentUser' => function () {
            $user = basename($_SERVER['HTTP_REFERER']) === 'account' ? kirby()->user() : kirby()->user(basename($_SERVER['HTTP_REFERER']));
            return site()->find('orders')->childrenAndDrafts()->filter(fn($p) => ($p->client()->isNotEmpty() && $p->client()->toUser() === $user));
        }
	],
	'pagesMethods' => [
		'join' => function (string $separator = ', ', string $field = 'title', bool $reverse = false) {
			$fields = $this->pluck($field);
			if ($reverse) {
				$fields = array_reverse($fields);
			}
			return join($separator, $fields);
		},
        'filterByUser' => function (string $field, User $user) {
            return $this->filter(function($page) use ($field, $user) {
                return $page->content()->get($field)->toUsers()->has($user);
            });
        }
	],
    'userMethods' => [
        'join' => function (string $separator = ', ', string $field = 'title', bool $reverse = false) {
            $fields = $this->pluck($field);
            if ($reverse) {
                $fields = array_reverse($fields);
            }
            return join($separator, $fields);
        },
        'filterPagesByCurrentUser' => function (Pages $pages, string $field, string $email) {
            $user = \kirby()->user($email);
            return $pages->filter(function($page) use ($field, $user) {
                return $page->content()->get($field)->toUsers()->has($user);
            });
        }
    ]
]);
