<?php

use Kirby\Cms\File;
use Kirby\Cms\Page;
use Kirby\Cms\User;
use Kirby\Toolkit\Date;
use Kirby\Uuid\Uuid;
use Kirby\Http\Route;

date_default_timezone_set('Europe/Berlin');

return [
    'panel' => [
        'css' => 'assets/css/panel.css'
    ],
    'hooks' => [
        'route:after' => function (Route $route, string $path, string $method, mixed $result) {
            #region Login interceptions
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
            #endregion
        },
        'page.update:after' => function (Page $newPage, Page $oldPage) {
            #region Order update
            if ($newPage->intendedTemplate()->name() === 'order') {
                // Mail notification: Order status changed
                if ($newPage->orderStatus()->value() != $oldPage->orderStatus()->value()) {
                    $client = $newPage->client()->toUser();
                    $name = $client->name();
                    $email = $client->email();
                    $newStatus = $newPage->orderStatus()->value();
                    $oldStatus = $oldPage->orderStatus()->value();
                    $newStatusLabel = $newPage->blueprint()->field('orderStatus')['options'][$newStatus]['text']['de'] ?? $newStatus;

                    $from = new User([
                        'email' => site()->email()->value(),
                        'name' => site()->fullTitle(),
                    ]);

                    $to = new User([
                        'email' => $email,
                        'name' => $name
                    ]);

                    kirby()->email([
                        'template' => 'customer-email-status-update',
                        'from'     => $from,
                        'to'       => $to,
                        'subject'  => '[' . site()->title() . '] Druckauftrag '
                            . $newPage->title() . ' – ' . $newStatusLabel,
                        'data'     => [
                            'name' => $name,
                            'newStatus'    => $newStatus,
                            'newStatusLabel' => $newStatusLabel,
                            'oldStatus' => $oldStatus,
                            'orderId' => $newPage->title(),
                            'orderURL' => $newPage->url(),
                        ],
                    ]);
                }
            }
            #endregion
        }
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
                        'text' => "Für den Zugang bzw. die Verwendung dieses Bereiches wird eine Autorisierung benötigt.\n\n Die Authentisierung kann mit einem zentralen Account der Hochschule Flensburg oder von uns ausgestellten alternativen Zugangsdaten erfolgen.",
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
