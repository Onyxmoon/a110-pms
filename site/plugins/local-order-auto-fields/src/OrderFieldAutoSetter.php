<?php

namespace A110\OrderAutoFields;

use Kirby\Cms\Page;

class OrderFieldAutoSetter
{
    public static function setProcessedByOnStatusChange(Page $newPage, Page $oldPage): void
    {
        if (!self::isOrderPage($newPage)) {
            return;
        }

        if (!self::hasStatusChanged($newPage, $oldPage)) {
            return;
        }

        $currentUser = kirby()->user();
        if (!$currentUser) {
            return;
        }

        if (!self::shouldAddUser($newPage, $currentUser->id())) {
            return;
        }

        self::addProcessedBy($newPage, $currentUser->id());
    }

    private static function isOrderPage(Page $page): bool
    {
        return $page->intendedTemplate()->name() === 'order';
    }

    private static function hasStatusChanged(Page $newPage, Page $oldPage): bool
    {
        return $oldPage->orderStatus()->value() !== $newPage->orderStatus()->value();
    }

    private static function shouldAddUser(Page $page, string $userId): bool
    {
        $currentProcessedBy = self::getProcessedByList($page);
        return !in_array($userId, $currentProcessedBy, true);
    }

    private static function getProcessedByList(Page $page): array
    {
        $value = $page->processedBy()->value();

        if (empty($value)) {
            return [];
        }

        // Handle both string (single user) and array (multiple users)
        if (is_string($value)) {
            return [$value];
        }

        return $value;
    }

    private static function addProcessedBy(Page $page, string $userId): void
    {
        $currentList = self::getProcessedByList($page);
        $currentList[] = $userId;

        $page->save([
            'processedBy' => $currentList
        ]);
    }
}