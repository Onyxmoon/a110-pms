<?php

/**
 * Migration script to reorganize emails into year-month folders
 * 
 * This script:
 * 1. Creates year-month folders (2024-01, 2025-08, etc.) under content/emails/
 * 2. Moves existing emails from year folders to year-month folders based on sentDate
 * 3. Preserves all email data and relationships
 * 
 * Usage: php migrate-emails-2.php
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

$emailsPath = $kirby->roots()->content() . '/emails';
$emailsPage = $kirby->site()->find('emails');

if (!$emailsPage) {
    echo "Error: Emails page not found!\n";
    exit(1);
}

echo "Starting email migration...\n";

// Get all email directories from year folders and organize by year-month
$emailsByYearMonth = [];
$items = scandir($emailsPath);
foreach ($items as $item) {
    if ($item === '.' || $item === '..' || $item === 'emails.txt') continue;
    
    $itemPath = $emailsPath . '/' . $item;
    if (is_dir($itemPath)) {
        // Check if this is a year folder (migrate from) or year-month folder (skip)
        if (preg_match('/^\d{4}$/', $item)) {
            echo "Processing year folder: $item\n";
            
            // Get emails from year folder
            $yearItems = scandir($itemPath);
            foreach ($yearItems as $yearItem) {
                if ($yearItem === '.' || $yearItem === '..' || $yearItem === $item . '.txt' || $yearItem === 'emails-year.txt') continue;
                
                $emailPath = $itemPath . '/' . $yearItem;
                if (is_dir($emailPath)) {
                    // Get year-month from email sentDate
                    $emailTxtPath = $emailPath . '/email.txt';
                    if (file_exists($emailTxtPath)) {
                        $content = file_get_contents($emailTxtPath);
                        if (preg_match('/SentDate:\s*(.+)/i', $content, $matches)) {
                            $sentDate = trim($matches[1]);
                            try {
                                $date = new DateTime($sentDate);
                                $yearMonth = $date->format('Y-m');
                                
                                if (!isset($emailsByYearMonth[$yearMonth])) {
                                    $emailsByYearMonth[$yearMonth] = [];
                                }
                                $emailsByYearMonth[$yearMonth][] = [
                                    'source' => $emailPath,
                                    'name' => $yearItem
                                ];
                            } catch (Exception $e) {
                                echo "    Warning: Could not parse date for $yearItem: $sentDate\n";
                            }
                        }
                    }
                }
            }
        } elseif (preg_match('/^\d{4}-\d{1,2}$/', $item)) {
            echo "Skipping existing year-month folder: $item\n";
            continue;
        }
    }
}

if (empty($emailsByYearMonth)) {
    echo "No emails found to migrate.\n";
    exit(0);
}

echo "Found emails for year-months: " . implode(', ', array_keys($emailsByYearMonth)) . "\n";

foreach ($emailsByYearMonth as $yearMonth => $emails) {
    echo "\nProcessing year-month $yearMonth with " . count($emails) . " emails...\n";
    
    $yearMonthPath = $emailsPath . '/' . $yearMonth;
    $yearMonthTxtPath = $yearMonthPath . '/emails-year.txt';
    
    // Create year-month directory if it doesn't exist
    if (!is_dir($yearMonthPath)) {
        mkdir($yearMonthPath, 0755, true);
        echo "Created year-month directory: $yearMonth\n";
    }
    
    // Create emails-year.txt file if it doesn't exist
    if (!file_exists($yearMonthTxtPath)) {
        $yearMonthContent = "Title: $yearMonth\n\n----\n\nTemplate: emails-year";
        file_put_contents($yearMonthTxtPath, $yearMonthContent);
        echo "Created year-month page file: emails-year.txt\n";
    }
    
    // Move emails to year-month directory
    foreach ($emails as $email) {
        $sourcePath = $email['source'];
        $emailName = $email['name'];
        $targetPath = $yearMonthPath . '/' . $emailName;
        
        if (is_dir($targetPath)) {
            echo "  Warning: Email already exists in year-month folder, skipping: $emailName\n";
            continue;
        }
        
        if (rename($sourcePath, $targetPath)) {
            echo "  Moved: $emailName\n";
        } else {
            echo "  Error: Failed to move $emailName\n";
        }
    }
}

// Clean up empty year folders
foreach (scandir($emailsPath) as $item) {
    if ($item === '.' || $item === '..' || $item === 'emails.txt') continue;
    
    $itemPath = $emailsPath . '/' . $item;
    if (is_dir($itemPath) && preg_match('/^\d{4}$/', $item)) {
        $yearItems = scandir($itemPath);
        $hasContent = false;
        foreach ($yearItems as $yearItem) {
            if ($yearItem !== '.' && $yearItem !== '..' && $yearItem !== $item . '.txt' && $yearItem !== 'emails-year.txt') {
                $hasContent = true;
                break;
            }
        }
        
        if (!$hasContent) {
            // Remove year folder files first
            foreach ($yearItems as $yearItem) {
                if ($yearItem !== '.' && $yearItem !== '..') {
                    unlink($itemPath . '/' . $yearItem);
                }
            }
            rmdir($itemPath);
            echo "Removed empty year folder: $item\n";
        }
    }
}

echo "\nEmail migration completed!\n";
echo "\nNext steps:\n";
echo "1. Test the panel to ensure emails are visible\n";
echo "2. Verify email relationships in orders still work\n";
echo "3. Remove this migration script once confirmed working\n";