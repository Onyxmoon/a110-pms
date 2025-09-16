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
            #region Redirect incidents collection page to incidents site tab
            if ($path === 'panel/pages/incidents' && $method === 'GET') {
                go('panel/site?tab=incidents');
            }
            #endregion
        },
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
        'page.create:after' => function (Page $page) {
            // Set defaults for new incidents
            if ($page->intendedTemplate()->name() === 'incident') {
                $updates = [];

                // Set reportedBy automatically
                if ($page->reportedBy()->isEmpty()) {
                    $updates['reportedBy'] = kirby()->user()->id();
                }

                // Set timestamp if empty or invalid
                if ($page->timestamp()->isEmpty() || $page->timestamp()->toTimestamp() <= 0) {
                    $updates['timestamp'] = time();
                }

                if (!empty($updates)) {
                    $page->update($updates);
                }
            }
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

            // Handle incident status changes for resolvedAt timestamp
            if ($newPage->intendedTemplate()->name() === 'incident') {
                $oldStatus = $oldPage->incidentStatus()->value();
                $newStatus = $newPage->incidentStatus()->value();

                // Set resolvedAt when incident becomes resolved or closed
                if (!in_array($oldStatus, ['resolved', 'closed']) && in_array($newStatus, ['resolved', 'closed'])) {
                    $newPage->update([
                        'resolvedAt' => time(),
                    ]);
                }

                // Clear resolvedAt when incident is reopened
                if (in_array($oldStatus, ['resolved', 'closed']) && !in_array($newStatus, ['resolved', 'closed'])) {
                    $newPage->update([
                        'resolvedAt' => '',
                    ]);
                }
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
