<?php

use A110\Email\EmailUtils;
use Kirby\Cms\File;
use Kirby\Cms\Page;
use Kirby\Cms\User;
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
            // Mail notification: Order status changed
            if ($newPage->orderStatus()->value() != $oldPage->orderStatus()->value()) {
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

                // Send update email
                if (kirby()->site()->mailSendingEnabled()->toBool() && $newPage->intendedTemplate()->name() === 'order') {
                    $client = $newPage->client()->toUser();
                    $newStatus = $newPage->orderStatus()->value();
                    $oldStatus = $oldPage->orderStatus()->value();
                    $newStatusLabel = $newPage->blueprint()->field('orderStatus')['options'][$newStatus]['text']['de'] ?? $newStatus;

                    $from = new User([
                        'email' => site()->email()->value(),
                        'name' => site()->fullTitle(),
                    ]);

                    try {
                        $email = kirby()->email([
                            'template' => 'customer-email-status-update',
                            'from'     => $from,
                            'to'       => $client,
                            'subject'  => '[' . site()->title() . '] Druckauftrag '
                                . $newPage->title() . ' – ' . $newStatusLabel,
                            'data'     => [
                                'name' => $client->name(),
                                'newStatus'    => $newStatus,
                                'newStatusLabel' => $newStatusLabel,
                                'oldStatus' => $oldStatus,
                                'orderId' => $newPage->title(),
                                'orderURL' => $newPage->url(),
                            ],
                        ]);

                        EmailUtils::createMailHistoryPage($email, $client, $newPage);
                    } catch (Exception $e) {

                    }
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
