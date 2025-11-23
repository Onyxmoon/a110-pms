<?php

namespace A110\OrderHistory;

use Kirby\Cms\Page;
use Kirby\Cms\User;
use Kirby\Exception\InvalidArgumentException;
use Kirby\Toolkit\Date;

class OrderChangeDetector
{
    private const array TRACKED_FIELDS = [
        'orderStatus',
        'client',
        'canceledReason',
        'format',
        'material',
        'quantity',
        'organizationalType',
        'organizationalUnit'
    ];

    /**
     * @throws InvalidArgumentException
     */
    public static function detectChanges(Page $oldPage, Page $newPage, ?User $currentUser): array
    {
        $changes = [];

        foreach (self::TRACKED_FIELDS as $field) {
            $oldValue = $oldPage->$field()->value();
            $newValue = $newPage->$field()->value();

            if ($oldValue === $newValue) {
                continue;
            }

            $changes[] = [
                'timestamp' => Date::now()->toString(),
                'changedBy' => self::getChangedByUser($currentUser),
                'field' => OrderFormatter::formatFieldName($newPage, $field),
                'oldValue' => OrderFormatter::formatValue($newPage, $field, $oldValue ?? ''),
                'newValue' => OrderFormatter::formatValue($newPage, $field, $newValue ?? '')
            ];
        }

        return $changes;
    }

    private static function getChangedByUser(?User $currentUser): ?string
    {
        if ($currentUser) {
            return $currentUser->id();
        }

        $kioskUser = kirby()->users()->filterBy('role', 'kiosk')->first();
        return $kioskUser?->id();
    }
}