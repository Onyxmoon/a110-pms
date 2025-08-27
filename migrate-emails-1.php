<?php

/**
 * Migration script to organize emails into year-based folders
 * 
 * This script:
 * 1. Creates year folders (2024, 2025, etc.) under content/emails/
 * 2. Moves existing emails to their respective year folders based on sentDate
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

// Get all email directories (excluding emails.txt and year folders)
$emailDirs = [];
$items = scandir($emailsPath);
foreach ($items as $item) {
    if ($item === '.' || $item === '..' || $item === 'emails.txt') continue;
    
    $itemPath = $emailsPath . '/' . $item;
    if (is_dir($itemPath)) {
        // Check if this is already a year folder
        if (preg_match('/^\d{4}$/', $item)) {
            echo "Skipping existing year folder: $item\n";
            continue;
        }
        
        // Try to determine year from email content
        $emailTxtPath = $itemPath . '/email.txt';
        if (file_exists($emailTxtPath)) {
            $content = file_get_contents($emailTxtPath);
            
            // Extract sentDate from email.txt content
            if (preg_match('/SentDate:\s*(.+)/i', $content, $matches)) {
                $sentDate = trim($matches[1]);
                try {
                    $date = new DateTime($sentDate);
                    $year = $date->format('Y');
                    
                    if (!isset($emailDirs[$year])) {
                        $emailDirs[$year] = [];
                    }
                    $emailDirs[$year][] = $item;
                } catch (Exception $e) {
                    echo "Warning: Could not parse date for $item: $sentDate\n";
                    // Fallback to current year
                    $year = date('Y');
                    if (!isset($emailDirs[$year])) {
                        $emailDirs[$year] = [];
                    }
                    $emailDirs[$year][] = $item;
                }
            } else {
                echo "Warning: No sentDate found in $item, using current year\n";
                // Fallback to current year
                $year = date('Y');
                if (!isset($emailDirs[$year])) {
                    $emailDirs[$year] = [];
                }
                $emailDirs[$year][] = $item;
            }
        } else {
            echo "Warning: No email.txt found in $item, skipping\n";
        }
    }
}

if (empty($emailDirs)) {
    echo "No emails found to migrate.\n";
    exit(0);
}

echo "Found emails for years: " . implode(', ', array_keys($emailDirs)) . "\n";

foreach ($emailDirs as $year => $emails) {
    echo "\nProcessing year $year with " . count($emails) . " emails...\n";
    
    $yearPath = $emailsPath . '/' . $year;
    $yearTxtPath = $yearPath . '/emails-year.txt';
    
    // Create year directory if it doesn't exist
    if (!is_dir($yearPath)) {
        mkdir($yearPath, 0755, true);
        echo "Created year directory: $year\n";
    }
    
    // Create emails-year.txt file if it doesn't exist
    if (!file_exists($yearTxtPath)) {
        $yearContent = "Title: $year\n\n----\n\nTemplate: emails-year";
        file_put_contents($yearTxtPath, $yearContent);
        echo "Created year page file: emails-year.txt\n";
    }
    
    // Move emails to year directory
    foreach ($emails as $emailDir) {
        $sourcePath = $emailsPath . '/' . $emailDir;
        $targetPath = $yearPath . '/' . $emailDir;
        
        if (is_dir($targetPath)) {
            echo "  Warning: Email already exists in year folder, skipping: $emailDir\n";
            continue;
        }
        
        if (rename($sourcePath, $targetPath)) {
            echo "  Moved: $emailDir\n";
        } else {
            echo "  Error: Failed to move $emailDir\n";
        }
    }
}

echo "\nEmail migration completed!\n";
echo "\nNext steps:\n";
echo "1. Test the panel to ensure emails are visible\n";
echo "2. Verify email relationships in orders still work\n";
echo "3. Remove this migration script once confirmed working\n";