<?php

namespace A110\OrderHistory;

use Kirby\Cms\Page;
use Kirby\Cms\User;

class OrderHistoryTracker
{
    private static bool $isUpdating = false;

    public static function track(Page $newPage, Page $oldPage): void
    {
        if (self::$isUpdating) {
            return;
        }

        if (!self::isOrderPage($newPage)) {
            return;
        }

        $currentUser = self::resolveCurrentUser($newPage);
        $changes = OrderChangeDetector::detectChanges($oldPage, $newPage, $currentUser);

        if (empty($changes)) {
            return;
        }

        self::saveChangesToHistory($newPage, $changes);
    }

    private static function isOrderPage(Page $page): bool
    {
        return $page->intendedTemplate()->name() === 'order';
    }

    private static function resolveCurrentUser(Page $page): ?User
    {
        $currentUser = kirby()->user();

        if (!$currentUser || $currentUser->id() === 'kirby') {
            return $page->client()->toUser();
        }

        return $currentUser;
    }

    private static function saveChangesToHistory(Page $page, array $changes): void
    {
        self::$isUpdating = true;

        $currentHistory = $page->changeHistory()->toStructure();
        $historyArray = $currentHistory->toArray();

        foreach ($changes as $change) {
            $historyArray[] = self::formatHistoryEntry($change);
        }

        $page->update(['changeHistory' => $historyArray]);

        self::$isUpdating = false;
    }

    private static function formatHistoryEntry(array $change): array
    {
        return [
            'timestamp' => $change['timestamp'],
            'changedBy' => $change['changedBy'] ? [$change['changedBy']] : [],
            'field' => $change['field'],
            'oldValueDisplay' => $change['oldValue']['display'],
            'oldValueText' => $change['oldValue']['text'],
            'oldValuePage' => $change['oldValue']['page'],
            'oldValueUser' => $change['oldValue']['user'],
            'newValueDisplay' => $change['newValue']['display'],
            'newValueText' => $change['newValue']['text'],
            'newValuePage' => $change['newValue']['page'],
            'newValueUser' => $change['newValue']['user']
        ];
    }
}