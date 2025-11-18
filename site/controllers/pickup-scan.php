<?php

use Kirby\Cms\App as Kirby;

return function (Kirby $kirby) {
    $user = $kirby->user();

    // Check if user is logged in and has admin or kiosk role
    if (!$user || !in_array($user->role()->name(), ['admin', 'kiosk'])) {
        go('/login');
    }

    $session = $kirby->session();
    $error = null;
    $success = null;
    $scannedOrders = $session->get('pickup.scannedOrders', []);

    // Handle POST requests
    if ($kirby->request()->is('POST') && csrf(get('csrf')) === true) {
        $action = get('action');

        // Scan a new order
        if ($action === 'scan') {
            $orderId = trim(get('orderId'));

            if (!empty($orderId)) {
                $orders = $kirby->site()
                    ->find('orders')
                    ->grandChildren()
                    ->filterBy('intendedTemplate', 'order');

                // Try to find by slug first (exact match)
                $order = $orders->findBy('slug', $orderId);

                // If not found, try to find by title (case-insensitive)
                if (!$order) {
                    $order = $orders->findBy('title', $orderId);
                }

                if ($order) {
                    // Check if order is ready for pickup
                    if ($order->orderStatus()->value() === 'ready') {
                        // Check if order is not already in list
                        if (!isset($scannedOrders[$orderId])) {
                            $scannedOrders[$orderId] = [
                                'id' => $orderId,
                                'title' => $order->title()->value(),
                                'timestamp' => $order->timestamp()->value(),
                                'client' => $order->client()->toUser()?->name() ?? 'Unbekannt',
                                'format' => $order->format()->toPage()?->fullName() ?? '',
                                'quantity' => $order->quantity()->value(),
                                'scannedAt' => time()
                            ];
                            $session->set('pickup.scannedOrders', $scannedOrders);
                            $success = 'Auftrag erfolgreich gescannt und zur Abholliste hinzugefügt.';
                        } else {
                            $error = 'Dieser Auftrag wurde bereits gescannt.';
                        }
                    } else {
                        $statusText = $order->formattedStatus();
                        $error = "Dieser Auftrag ist nicht abholbereit. Der aktuelle Status lautet: $statusText.";
                    }
                } else {
                    $error = 'Auftrag nicht gefunden';
                }
            }
        }

        // Remove an order from the list
        elseif ($action === 'remove') {
            $orderId = get('orderId');
            if (isset($scannedOrders[$orderId])) {
                unset($scannedOrders[$orderId]);
                $session->set('pickup.scannedOrders', $scannedOrders);
                $success = 'Auftrag wurde aus der Liste entfernt.';
            }
        }

        // Confirm pickup for all scanned orders
        elseif ($action === 'confirm') {
            if (!empty($scannedOrders)) {
                $confirmedCount = 0;
                $failedOrders = [];

                $kirby->impersonate('kirby');

                foreach ($scannedOrders as $orderId => $orderData) {
                    $orders = $kirby->site()
                        ->find('orders')
                        ->grandChildren()
                        ->filterBy('intendedTemplate', 'order');

                    // Try to find by slug first, then by title
                    $order = $orders->findBy('slug', $orderId);
                    if (!$order) {
                        $order = $orders->findBy('title', $orderId);
                    }

                    if ($order && $order->orderStatus()->value() === 'ready') {
                        try {
                            $order->update([
                                'orderStatus' => 'collected'
                            ]);
                            $confirmedCount++;
                        } catch (Exception $e) {
                            $failedOrders[] = $orderId;
                        }
                    } else {
                        $failedOrders[] = $orderId;
                    }
                }

                // Clear the scanned orders list
                $scannedOrders = [];
                $session->set('pickup.scannedOrders', $scannedOrders);

                if ($confirmedCount > 0) {
                    $success = "$confirmedCount " . ($confirmedCount > 1 ? "Aufträge" : "Auftrag") . " erfolgreich als abgeholt bestätigt. Vielen Dank!";
                }

                if (!empty($failedOrders)) {
                    $error = 'Einige Aufträge konnten nicht bestätigt werden: ' . implode(', ', $failedOrders);
                }
            } else {
                $error = 'Keine Aufträge zum Bestätigen vorhanden.';
            }
        }
    }

    return [
        'scannedOrders' => $scannedOrders,
        'error' => $error,
        'success' => $success
    ];
};