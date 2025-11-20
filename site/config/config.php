<?php

use Kirby\Cms\File;
use Kirby\Cms\Page;
use Kirby\Http\Route;
use Kirby\Toolkit\Date;
use Kirby\Uuid\Uuid;

date_default_timezone_set('Europe/Berlin');

return [
    'panel' => [
        'css' => 'assets/css/panel.css'
    ],
    'hooks' => [
        'route:before' => function (Route $route, string $path, string $method) {
            #region Redirect order collection page to order site tab
            if ($path === 'panel/pages/orders' && $method === 'GET') {
                go('panel/site?tab=orders');
            }
            #endregion
            #region Redirect products collection page to products site tab
            if ($path === 'panel/pages/products' && $method === 'GET') {
                go('panel/site?tab=products');
            }
            #endregion
            #region Redirect materials collection page to materials site tab
            if ($path === 'panel/pages/materials' && $method === 'GET') {
                go('panel/site?tab=materials');
            }
            #endregion
            #region Redirect emails collection page to emails site tab
            if ($path === 'panel/pages/emails' && $method === 'GET') {
                go('panel/site?tab=emails');
            }
            #endregion
        },
        'route:after' => function (Route $route, string $path, string $method, mixed $result) {
            #region Login interceptions
            // Kiosk users can only access pickup-scan and logout
            if (kirby()->user()?->role()->name() === 'kiosk'
                && !in_array($path, ['pickup-scan', 'logout'])) {
                go('/pickup-scan');
            }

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
        'page.update:after' => function (Page $newPage, Page $oldPage)   {
            // Insert account that processes the order once the order is processed
            if (
                $oldPage->orderStatus()->value() === 'pending' &&
                $newPage->orderStatus()->value() === 'inProgress' &&
                $newPage->processedBy()->isEmpty()
            ) {
                $newPage->update([
                    'processedBy' => kirby()->user()->id(),
                ]);
            }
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
            'pattern' => 'pickup-scan',
            'language' => '*',
            'method' => 'GET|POST',
            'action' => function () {
                return Page::factory([
                    'slug' => 'pickup-scan',
                    'template' => 'pickup-scan',
                    'content' => [
                        'title' => 'Selbstabholung',
                        'date' => Date::now()->toString(),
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
        ],
        [
            'pattern' => 'orders/(:any)',
            'action'  => function($orderSlug) {
                // Redirect old order URLs to new year-based structure
                if ($order = site()->find('orders')->grandChildren()->findBy('slug', $orderSlug)) {
                    go($order->url());
                }
                $this->next();
            }
        ]
    ]
];
