<?php

/**
 * Migration script to organize orders into year-based folders
 *
 * This script:
 * 1. Creates year folders (2024, 2025, etc.) under content/orders/
 * 2. Moves existing orders to their respective year folders
 * 3. Preserves all order data, files, and relationships
 *
 * Usage: php migrate-orders.php
 */

require_once 'vendor/autoload.php';

use Kirby\Cms\App as Kirby;
use Kirby\Filesystem\Dir;
use Kirby\Filesystem\F;

// Initialize Kirby
$kirby = new Kirby([
    'roots' => [
        'index'   => __DIR__,
        'base'    => __DIR__,
        'content' => __DIR__ . '/content',
        'site'    => __DIR__ . '/site',
    ]
]);

$ordersPath = $kirby->roots()->content() . '/orders';
$ordersPage = $kirby->site()->find('orders');

if (!$ordersPage) {
    echo "Error: Orders page not found!\n";
    exit(1);
}

echo "Starting order migration...\n";

// Get all order directories (excluding orders.txt)
$orderDirs = [];
$items = scandir($ordersPath);
foreach ($items as $item) {
    if ($item === '.' || $item === '..' || $item === 'orders.txt') continue;

    $itemPath = $ordersPath . '/' . $item;
    if (is_dir($itemPath)) {
        // Check if this looks like an order (starts with year_)
        if (preg_match('/^(\d{4})_/', $item, $matches)) {
            $year = $matches[1];
            if (!isset($orderDirs[$year])) {
                $orderDirs[$year] = [];
            }
            $orderDirs[$year][] = $item;
        } else {
            echo "Warning: Skipping directory that doesn't match pattern: $item\n";
        }
    }
}

if (empty($orderDirs)) {
    echo "No orders found to migrate.\n";
    exit(0);
}

echo "Found orders for years: " . implode(', ', array_keys($orderDirs)) . "\n";

foreach ($orderDirs as $year => $orders) {
    echo "\nProcessing year $year with " . count($orders) . " orders...\n";

    $yearPath = $ordersPath . '/' . $year;
    $yearTxtPath = $yearPath . '/' . 'orders-year' . '.txt';

    // Create year directory if it doesn't exist
    if (!is_dir($yearPath)) {
        mkdir($yearPath, 0755, true);
        echo "Created year directory: $year\n";
    }

    // Create year.txt file if it doesn't exist
    if (!file_exists($yearTxtPath)) {
        $yearContent = "Title: $year\n\n----\n\nTemplate: orders-year";
        file_put_contents($yearTxtPath, $yearContent);
        echo "Created year page file: orders-year.txt\n";
    }

    // Move orders to year directory
    foreach ($orders as $orderDir) {
        $sourcePath = $ordersPath . '/' . $orderDir;
        $targetPath = $yearPath . '/' . $orderDir;

        if (is_dir($targetPath)) {
            echo "  Warning: Order already exists in year folder, skipping: $orderDir\n";
            continue;
        }

        if (rename($sourcePath, $targetPath)) {
            echo "  Moved: $orderDir\n";
        } else {
            echo "  Error: Failed to move $orderDir\n";
        }
    }
}

echo "\nMigration completed!\n";
echo "\nNext steps:\n";
echo "1. Test the panel to ensure orders are visible\n";
echo "2. Test creating a new order\n";
echo "3. Verify email relationships still work\n";
echo "4. Remove this migration script once confirmed working\n";