<?php

date_default_timezone_set('Europe/Berlin');

return [
    'hooks' => [
        'route:after' => function (Kirby\Http\Route $route, string $path, string $method, mixed $result, bool $final) {
            if ($result instanceof \Kirby\Cms\Page
                && !in_array($result?->intendedTemplate(), ['default', 'home', 'error', 'login'])
                && !kirby()->user()) {
                go('/login');
            } elseif ($result instanceof \Kirby\Cms\File && !kirby()->user()) {
                go('/login');
            }
        },
    ],
    'routes' => [
        [
            'pattern' => 'login',
            'language' => '*',
            'action' => function () {
                return Page::factory([
                    'slug' => 'login',
                    'template' => 'login',
                    'model' => 'login',
                    'content' => [
                        'title' => 'Anmeldung',
                        'date' => \Kirby\Toolkit\Date::now(),
                        'text' => 'Für den Zugang bzw. die Verwendung dieses Bereiches wird eine Autorisierung benötigt. Die Authentisierung kann anhand eines zentralen Accounts der Hochschule Flensburg oder alternativer Zugangsdaten erfolgen.',
                        'uuid' => \Kirby\Uuid\Uuid::generate(),
                    ]
                ]);
            }
        ],
        [
            'pattern' => 'logout',
            'action'  => function() {
                if ($user = kirby()->user()) {
                    $user->logout();
                }
                go();
            }
        ]
    ]
];
