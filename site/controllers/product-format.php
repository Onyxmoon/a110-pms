<?php

use A110\FilePond\Helper;
use A110\LocalEmail\EmailUtils;
use Kirby\Cms\App as Kirby;
use Kirby\Cms\Page;
use Kirby\Cms\Site;
use Kirby\Cms\User;
use Kirby\Filesystem\F;
use Kirby\Filesystem\Mime;
use Kirby\Toolkit\Html;
use Kirby\Toolkit\Str;
use Kirby\Uuid\Uuid;

return function (Kirby $kirby, Site $site, Page $page) {
    $alerts = [];
    $success = '';
    $data = false;

    $user = $kirby->user();

    if ($kirby->request()->is('POST') && get('submit') && !$site->disableOrders()->toBool()) {
        // // check the honeypot
        // if (empty(get('website')) === false) {
        //   go($page->url());
        //   exit();
        // }

        // // we only want 3 files
        // if (count($uploads) > 3) {
        //   $alerts['exceedMax'] = 'You may only upload 3 files.';
        //   return compact('alerts', 'success');
        // }

        // authenticate as almighty
        $kirby->impersonate('kirby', function () use ($kirby, $site, $page, $user, &$alerts, &$success, &$data) {
            $orderId = '';

            // Generate unique order ID and ensure year folder exists
            $currentYear = date('Y');
            $ordersPage = page('page://SQgD6luczt9LmMwI');
            $yearPage = $ordersPage->findPageOrDraft($currentYear);
            
            // Create year page if it doesn't exist
            if (!$yearPage) {
                $yearPage = $ordersPage->createChild([
                    'slug' => $currentYear,
                    'template' => 'orders-year',
                    'isDraft' => false,
                    'content' => [
                        'title' => $currentYear,
                    ],
                ]);
                $yearPage->changeStatus('listed');
            }
            
            do {
                $orderId = Str::upper(Uuid::generate(6));
            } while ($yearPage->findPageOrDraft($orderId) != null);

            $data = [
                'material' => get('material'),
                'quantity' => get('quantity'),
                'comment' => get('comment'),
                'phone' => get('phone'),
                'purpose' => get('purpose'),
                'organizationalType' => get('organizationalType'),
                'organizationalUnit' => get('organizationalUnit'),
            ];

            // Add dimensioning data if enabled
            if ($page->dimensioningEnabled()->toBool()) {
                $data['dimensioningEnabled'] = true;
                $data['dimensioningX'] = get('dimensioningX');
                $data['dimensioningY'] = get('dimensioningY');
                $data['dimensioningUnit'] = $page->dimensioningUnit()->value();
            }

            $rules = [
                'material' => $page->materials()->isEmpty() ? [] : ['required'],
                'quantity' => ['required', 'num'],
                'phone' => ['tel'],
                'purpose' => ['required'],
                'organizationalType' => ['required'],
                'organizationalUnit' => ['required'],
            ];

            // Add validation for dimensioning fields if enabled
            if ($page->dimensioningEnabled()->toBool()) {
                $rules['dimensioningX'] = ['required', 'num', 'min' => 0];
                $rules['dimensioningY'] = ['required', 'num', 'min' => 0];
                $messages['dimensioningX'] = 'Bitte geben Sie eine gültige <a href="#dimensioningX">Breite</a> ein.';
                $messages['dimensioningY'] = 'Bitte geben Sie eine gültige <a href="#dimensioningY">Höhe</a> ein.';
            }

            $messages = [
                'material' => 'Bitte wählen Sie ein <a href="#material-' . ($page->materials()->toPages()->first()?->uuid() ?? '') . '">Material</a> aus.',
                'quantity' => 'Bitte geben Sie eine <a href="#quantity">Menge</a> an.',
                'phone' => 'Bitte geben Sie eine gültige <a href="#phone">Telefonnummer</a> an.',
                'purpose' => 'Bitte geben Sie einen <a href="#purpose">Verwendungszweck</a> an.',
                'organizationalType' => 'Bitte geben Sie den <a href="#organizationalType">Organisationstyp</a> an, in dem Sie arbeiten.',
                'organizationalUnit' => 'Bitte geben Sie den Namen der <a href="#organizationalUnit">Organisationseinheit</a> an, in der Sie arbeiten.',
            ];


            if (invalid($data, $rules, $messages)) {
                $alerts = invalid($data, $rules, $messages);
            } else {
                // Validate context/area combination
                $orderContexts = $site->orderContexts()->toStructure();
                $selectedContext = $data['organizationalType'];
                $selectedArea = $data['organizationalUnit'];
                
                $isValidCombination = false;
                foreach ($orderContexts as $contextItem) {
                    if ($contextItem->context()->value() === $selectedContext) {
                        $availableAreas = $contextItem->area()->value();
                        
                        // Check if selected area is in the list of available areas
                        if (in_array($selectedArea, $availableAreas)) {
                            $isValidCombination = true;
                            break;
                        }
                        
                        // Check if "other" is allowed and area is not empty
                        if ($contextItem->allowother()->toBool() && !empty($selectedArea) && !in_array($selectedArea, $availableAreas)) {
                            $isValidCombination = true;
                            break;
                        }
                        
                        break;
                    }
                }
                
                if (!$isValidCombination) {
                    $alerts['organizationalCombination'] = 'Die Kombination aus Kontext und Bereich ist nicht gültig. Bitte wählen Sie eine gültige Kombination aus.';
                }
            }
            
            if (empty($alerts)) {
                $order = $yearPage->createChild([
                    'slug' => $orderId,
                    'template' => 'order',
                    'isDraft' => false,
                    'content' => array_merge($data, [
                        'title' => $orderId,
                        'timestamp' => date('c'),
                        'format' => '- ' . $page->uuid(),
                        'orderStatus' => 'pending',
                        'client' => '- ' . $user->uuid(),
                        'material' => !empty($data['material']) ? '- ' . $data['material'] : ''
                    ]),
                ]);
                $order->changeStatus('listed');

                // Handle both regular uploads and FilePond temp files
                $uploads = $kirby->request()->files()->get('file');
                $tempFileIds = get('file') ?: [];
                
                // Process temp files and merge with regular uploads
                if (!empty($tempFileIds)) {
                    $uploads = Helper::processTempFiles($uploads, $tempFileIds);
                }

                try {
                    foreach ($uploads as $upload) {
                        // check for duplicate
                        $files = $order->files();
                        $duplicates = $files->filter(function ($file) use ($upload) {
                            // get original safename without prefix
                            $pos = strpos($file->filename(), '_');
                            $originalSafename = substr($file->filename(), $pos + 1);

                            return $originalSafename === F::safeName($upload['name']) &&
                                $file->mime() === $upload['type'] &&
                                $file->size() === $upload['size'];
                        });

                        if ($duplicates->count() > 0) {
                            $alerts[$upload['name']] = "The file already exists";
                            break;
                        }

                        $tmpDir = kirby()->roots()->index() . '/tmp/uploads/';

                        if (!is_dir($tmpDir)) {
                            mkdir($tmpDir, 0775, true); // rekursiv erstellen
                        }

                        $filename   = crc32($upload['name'] . microtime()) . '_' . F::safeName($upload['name']);
                        $targetPath = $tmpDir . $filename;
                        rename($upload['tmp_name'], $targetPath);

                        $file = $order->createFile([
                            'source' => $targetPath,
                            'filename' => $filename,
                            'template' => 'upload'
                        ], true);

                        $file->update([
                            'date' => date('c'),
                            'originalName' => $upload['name'],
                        ]);
                    }
                } catch (Exception $e) {
                    $alerts['file'] = $e->getMessage();
                }
                
                // Clean up processed temp files
                if (!empty($tempFileIds) && is_array($uploads)) {
                    Helper::cleanupProcessedTempFiles($uploads);
                }

                if (empty($alerts) && $kirby->site()->mailSendingEnabled()->toBool()) {
                    try {
                        $from = new User([
                            'email' => $site->email()->value(),
                            'name' => $site->fullTitle(),
                        ]);

                        // Customer mail
                        if ($site->emailOrderIncomingToClientEnabled()->toBool()) {
                            EmailUtils::send(
                                $from,
                                $user,
                                kirby()->site()->emailOrderIncomingToClientSubject()->text(),
                                kirby()->site()->emailTemplateOrderIncomingToClient()->kirbytext(),
                                kirby()->site()->emailTemplateSignatureToClient()->kirbytext(),
                                [
                                    'clientName' => $user->name(),
                                    'newStatus' => 'pending',
                                    'oldStatus' => 'pending',
                                    'orderId' => $orderId,
                                    'orderURL' => $order->url(),
                                    'orderProduct' => $order->format()->toPage()->fullName(),
                                ],
                                $order
                            );
                        }

                        // Internal mail
                        if ($site->emailOrderIncomingToInternalEnabled()->toBool()) {
                            $recipients = $site->mailInternalRecipients()->toUsers();
                            foreach ($recipients as $recipient) {
                                EmailUtils::send(
                                    $from,
                                    $recipient,
                                    kirby()->site()->emailOrderIncomingToInternalSubject()->text(),
                                    kirby()->site()->emailTemplateOrderIncomingToInternal()->kirbytext(),
                                    kirby()->site()->emailTemplateSignatureToInternal()->kirbytext(),
                                    [
                                        'clientName' => $user->name(),
                                        'newStatus' => 'pending',
                                        'oldStatus' => 'pending',
                                        'orderId' => $orderId,
                                        'orderURL' => $order->panel()->url(),
                                        'orderProduct' => $order->format()->toPage()->fullName(),
                                    ],
                                    $order,
                                    null,
                                    $user
                                );
                            }
                        }
                    } catch (Exception $error) {
                        if (option('debug')) {
                            $alerts['email'] = $error->getMessage();
                        } else {
                            $alerts['email'] = 'Ein Fehler beim Abschließen des Druckauftrags ist aufgetreten. Bitte wenden Sie sich direkt ' . Html::email($site->email(), 'an ' . $site->title()) . ' mit der Fehlermeldung.';
                        }
                    }
                }

                if (get('save-contact-information') === 'on') {
                    $user->update([
                        'phone' => $data['phone'],
                        'organizationalType' => $data['organizationalType'],
                        'organizationalUnit' => $data['organizationalUnit'],
                    ]);
                }

                if (empty($alerts)) {
                    $success = 'Der Druckauftrag wurde erfolgreich aufgenommen. In Kürze folgt eine Bestätigung per E-Mail.';
                    $data = false;
                } else {
                    $order->delete(true);
                }
            }
        });
    } else {
        $data = [
            'phone' => $user?->phone()->value() ?? '',
            'organizationalType' => $user?->organizationalType()->value() ?? '',
            'organizationalUnit' => $user?->organizationalUnit()->value() ?? '',
        ];
    }

    return compact('alerts', 'success', 'data');
};
