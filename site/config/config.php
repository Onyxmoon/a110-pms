<?php

use Kirby\Cms\File;
use Kirby\Cms\Page;
use Kirby\Toolkit\Date;
use Kirby\Uuid\Uuid;
use Kirby\Http\Route;

date_default_timezone_set('Europe/Berlin');

return [
    'hooks' => [
        'route:after' => function (Route $route, string $path, string $method, mixed $result) {
            if (str_starts_with($path, 'panel') && !kirby()->user()) {
                if (str_starts_with($path, 'panel/logout')) {
                    kirby()->session()->data()->set("loginRedirectDestination", '/panel');
                } else {
                    kirby()->session()->data()->set("loginRedirectDestination", $path);
                }
                kirby()->session()->commit();
                go('/login');
            }
            if ($result instanceof Page
                && !in_array($result?->intendedTemplate(), ['default', 'home', 'error', 'login'])
                && !kirby()->user()) {
                kirby()->session()->data()->set("loginRedirectDestination", $path);
                kirby()->session()->commit();
                go('/login');
            } elseif ($result instanceof File && !kirby()->user()) {
                kirby()->session()->data()->set("loginRedirectDestination", $path);
                kirby()->session()->commit();
                go('/login');
            }
        },
    ],
    'routes' => [
        [
            'pattern' => 'login',
            'language' => '*',
            'method' => 'GET|POST',
            'action' => function () {
                return Page::factory([
                    'slug' => 'login',
                    'template' => 'login',
                    'model' => 'login',
                    'content' => [
                        'title' => 'Anmeldung',
                        'date' => Date::now()->toString(),
                        'text' => "Für den Zugang bzw. die Verwendung dieses Bereiches wird eine Autorisierung benötigt.\n\n Die Authentisierung kann mit einem zentralen Account der Hochschule Flensburg oder alternativen Zugangsdaten erfolgen.",
                        'uuid' => Uuid::generate(),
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
