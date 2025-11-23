<?php

namespace A110\OrderHistory;

use Kirby\Cms\Page;

class OrderFormatter
{
    private const array EMPTY_VALUE = [
        'display' => '-',
        'text' => '',
        'page' => '',
        'user' => ''
    ];

    public static function formatValue(Page $page, string $field, string $value): array
    {
        if (empty($value)) {
            return self::EMPTY_VALUE;
        }

        return match ($field) {
            'orderStatus' => self::formatOrderStatus($page, $value),
            'client', 'processedBy' => self::formatUser($value),
            'format', 'material' => self::formatPage($value),
            default => self::formatText($value)
        };
    }

    public static function formatFieldName(Page $page, string $field): string
    {
        $fieldConfig = $page->blueprint()->field($field);
        $de = $fieldConfig['label']['de'] ?? $field;
        $en = $fieldConfig['label']['en'] ?? $field;

        return $de !== $en ? "$de / $en" : $en;
    }

    private static function formatOrderStatus(Page $page, string $value): array
    {
        $fieldConfig = $page->blueprint()->field('orderStatus');
        $de = $fieldConfig['options'][$value]['text']['de'] ?? $value;
        $en = $fieldConfig['options'][$value]['text']['en'] ?? $value;

        return [
            'display' => "$de/$en",
            'text' => $value,
            'page' => '',
            'user' => ''
        ];
    }

    private static function formatUser(string $value): array
    {
        $userId = str_replace('- ', '', $value);
        $user = kirby()->user($userId);
        $displayName = $user ? $user->name()->value() : $userId;

        return [
            'display' => $displayName,
            'text' => '',
            'page' => '',
            'user' => $value
        ];
    }

    private static function formatPage(string $value): array
    {
        $pageId = str_replace('- ', '', $value);
        $page = kirby()->page($pageId);
        $title = $page ? $page->title()->value() : $pageId;

        return [
            'display' => $title,
            'text' => '',
            'page' => $value,
            'user' => ''
        ];
    }

    private static function formatText(string $value): array
    {
        return [
            'display' => $value,
            'text' => $value,
            'page' => '',
            'user' => ''
        ];
    }
}