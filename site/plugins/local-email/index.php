<?php

use Kirby\Cms\App as Kirby;

use A110\LocalEmail\EmailUtils;
use Kirby\Cms\Page;
use Kirby\Cms\User;
use Kirby\Filesystem\F;

F::loadClasses([
    'A110\\LocalEmail\\EmailUtils' => './src/EmailUtils.php'
], __DIR__);

Kirby::plugin('a110/local-email', [
    'hooks' => [
        'page.update:after' => function (Page $newPage, Page $oldPage) {
            #region Order update
            // Mail notification: Order status changed
            if ($newPage->intendedTemplate()->name() === 'order'
                && $newPage->orderStatus()->value() != $oldPage->orderStatus()->value()) {

                // Send update email
                if (kirby()->site()->mailSendingEnabled()->toBool()) {
                    $client = $newPage->client()->toUser();
                    $newStatus = $newPage->orderStatus()->value();
                    $oldStatus = $oldPage->orderStatus()->value();
                    $newStatusLabel = $newPage->blueprint()->field('orderStatus')['options'][$newStatus]['text']['de'] ?? $newStatus;
                    $oldStatusLabel = $newPage->blueprint()->field('orderStatus')['options'][$oldStatus]['text']['de'] ?? $oldStatus;

                    $from = new User([
                        'email' => site()->email()->value(),
                        'name' => site()->fullTitle(),
                    ]);

                    // Send to internal
                    if (kirby()->site()->emailOrderStateChangedToInternalEnabled()->toBool()) {
                        $bodyTemplate = match ($newStatus) {
                            'inProgress' => kirby()->site()->emailOrderStateInProgressToInternalTemplate()->kirbytext(),
                            'ready' => kirby()->site()->emailOrderStateReadyToInternalTemplate()->kirbytext(),
                            'collected' => kirby()->site()->emailOrderStateCollectedToInternalTemplate()->kirbytext(),
                            'cancelled' => kirby()->site()->emailOrderStateCancelledToInternalTemplate()->kirbytext(),
                            'pending' => kirby()->site()->emailOrderStatePendingToInternalTemplate()->kirbytext(),
                            default => "",
                        };

                        try {
                            $recipients = site()->mailInternalRecipients()->toUsers();
                            foreach ($recipients as $recipient) {
                                EmailUtils::send($from, $recipient,
                                    kirby()->site()->emailOrderStateChangedToInternalSubject()->text(),
                                    $bodyTemplate,
                                    kirby()->site()->emailTemplateSignatureToInternal()->kirbytext(),
                                    [
                                        'clientName' => $client->name(),
                                        'newStatus' => $newStatusLabel,
                                        'oldStatus' => $oldStatusLabel,
                                        'orderId' => $newPage->title(),
                                        'orderURL' => $newPage->url(),
                                        'orderProduct' => $newPage->format()->toPage()->fullName(),
                                        'orderCanceledReason' => $newPage->canceledReason()->kirbytextinline(),
                                    ],
                                    $newPage
                                );
                            }
                        } catch (Exception $e) {
                            throw new Exception("Die Statusänderung konnte nicht gesendet werden. " . $e->getMessage());
                        }
                    }

                    // Send to client
                    if (kirby()->site()->emailOrderStateChangedToClientEnabled()->toBool()) {
                        $bodyTemplate = match ($newStatus) {
                            'inProgress' => kirby()->site()->emailOrderStateInProgressToClientTemplate()->kirbytext(),
                            'ready' => kirby()->site()->emailOrderStateReadyToClientTemplate()->kirbytext(),
                            'collected' => kirby()->site()->emailOrderStateCollectedToClientTemplate()->kirbytext(),
                            'cancelled' => kirby()->site()->emailOrderStateCancelledToClientTemplate()->kirbytext(),
                            'pending' => kirby()->site()->emailOrderStatePendingToClientTemplate()->kirbytext(),
                            default => "",
                        };

                        try {
                            EmailUtils::send($from, $client,
                                kirby()->site()->emailOrderStateChangedToClientSubject()->text(),
                                $bodyTemplate,
                                kirby()->site()->emailTemplateSignatureToClient()->kirbytext(),
                                [
                                    'clientName' => $client->name(),
                                    'newStatus' => $newStatusLabel,
                                    'oldStatus' => $oldStatusLabel,
                                    'orderId' => $newPage->title(),
                                    'orderURL' => $newPage->url(),
                                    'orderProduct' => $newPage->format()->toPage()->fullName(),
                                    'orderCanceledReason' => $newPage->canceledReason()->kirbytextinline(),
                                ],
                                $newPage
                            );
                        } catch (Exception $e) {
                            throw new Exception("Die Statusänderung konnte nicht gesendet werden. " . $e->getMessage());
                        }
                    }
                }
            }
            #endregion
        }
    ]
]);