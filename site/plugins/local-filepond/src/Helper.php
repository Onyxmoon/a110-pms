<?php

namespace A110\FilePond;

use Kirby\Cms\Page;
use Kirby\Cms\File;
use Kirby\Filesystem\F;
use Exception;

class Helper 
{
    /**
     * Get temporary files directory
     */
    public static function getTempDir(): string
    {
        $tempDir = kirby()->root() . '/' . option('a110.local-filepond.tempDir', 'tmp/uploads');
        
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        
        return $tempDir;
    }
    
    /**
     * Process temporary files from FilePond and integrate with existing file handling
     */
    public static function processTempFiles($uploads, array $tempFileIds = []): array
    {
        $processedFiles = [];
        $tempDir = self::getTempDir();
        
        // Process FilePond temporary files first
        foreach ($tempFileIds as $tempId) {
            try {
                $tempFiles = glob($tempDir . '/' . $tempId . '_*');
                
                if (empty($tempFiles)) {
                    continue;
                }
                
                $tempFilePath = $tempFiles[0];
                $originalName = substr(basename($tempFilePath), strlen($tempId) + 1);
                
                // Create upload array in the same format as regular uploads
                $processedFiles[] = [
                    'name' => $originalName,
                    'type' => mime_content_type($tempFilePath),
                    'size' => filesize($tempFilePath),
                    'tmp_name' => $tempFilePath,
                    'error' => 0,
                    'temp_id' => $tempId
                ];
                
            } catch (Exception $e) {
                error_log("FilePond: Error processing temp file {$tempId}: " . $e->getMessage());
                continue;
            }
        }
        
        // Add regular uploads to the processed files
        if ($uploads && is_array($uploads)) {
            foreach ($uploads as $upload) {
                $processedFiles[] = $upload;
            }
        }
        
        return $processedFiles;
    }
    
    /**
     * Clean up temporary files after processing
     */
    public static function cleanupProcessedTempFiles(array $processedFiles): void
    {
        foreach ($processedFiles as $file) {
            if (isset($file['temp_id']) && isset($file['tmp_name'])) {
                // Only remove if it's a temp file
                if (str_starts_with($file['tmp_name'], self::getTempDir())) {
                    @unlink($file['tmp_name']);
                }
            }
        }
    }
    
    /**
     * Clean up old temporary files
     */
    public static function cleanupTempFiles(int $maxAge = null): void
    {
        $maxAge = $maxAge ?? option('a110.local-filepond.cleanupInterval', 3600);
        $tempDir = self::getTempDir();
        
        if (!is_dir($tempDir)) {
            return;
        }
        
        $files = glob($tempDir . '/*');
        $now = time();
        
        foreach ($files as $file) {
            if (is_file($file) && ($now - filemtime($file)) > $maxAge) {
                @unlink($file);
            }
        }
    }
    
    /**
     * Validate uploaded file against FilePond rules
     */
    public static function validateFile(array $file): array
    {
        $errors = [];
        $maxSize = self::parseSize(option('a110.local-filepond.maxFileSize', '150MB'));
        $acceptedTypes = option('a110.local-filepond.acceptedFileTypes', ['application/pdf']);
        
        // Check file size
        if ($file['size'] > $maxSize) {
            $maxSizeMB = round($maxSize / (1024 * 1024), 2);
            $errors[] = "Datei ist zu groß. Maximum: {$maxSizeMB} MB";
        }
        
        // Check MIME type
        if (!in_array($file['type'], $acceptedTypes)) {
            $allowedTypes = implode(', ', $acceptedTypes);
            $errors[] = "Dateityp nicht erlaubt. Erlaubt: {$allowedTypes}";
        }
        
        // Check file extension
        $extension = strtolower(F::extension($file['name']));
        if ($extension !== 'pdf') {
            $errors[] = "Dateiendung nicht erlaubt. Nur PDF-Dateien sind erlaubt.";
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * Parse size string to bytes
     */
    public static function parseSize(string $size): int
    {
        $size = trim($size);

        // Split Zahl und Einheit
        if (preg_match('/^(\d+(?:\.\d+)?)([KMGTP]?)(B)?$/i', $size, $matches)) {
            $value = (float) $matches[1];
            $unit  = strtoupper($matches[2]);

            switch ($unit) {
                case 'T': $value *= 1024;
                case 'G': $value *= 1024;
                case 'M': $value *= 1024;
                case 'K': $value *= 1024;
            }

            return (int) round($value);
        }

        // Wenn keine Einheit erkannt → einfach Zahl zurückgeben
        return (int) $size;
    }
    
    /**
     * Generate JavaScript configuration
     */
    public static function getJSConfig(): array
    {
        return [
            'server' => [
                'process' => '/local-filepond/upload',
                'revert' => '/local-filepond/upload',
                'patch' => option('a110.local-filepond.chunkUploads', true) ? '/local-filepond/chunk/' : null
            ],
            'acceptedFileTypes' => option('a110.local-filepond.acceptedFileTypes', ['application/pdf']),
            'maxFileSize' => option('a110.local-filepond.maxFileSize', '150MB'),
            'maxFiles' => option('a110.local-filepond.maxFiles', 10),
            'allowMultiple' => true,
            'required' => false,
            'checkValidity' => true,
            'credits' => false,
            'chunkUploads' => option('a110.local-filepond.chunkUploads', true),
            'chunkSize' => option('a110.local-filepond.chunkSize', 1024 * 1024 * 5), // 5MB
            'labelIdle' => option('a110.local-filepond.labels.idle'),
            'labelInvalidField' => option('a110.local-filepond.labels.invalidField'),
            'labelFileWaitingForSize' => option('a110.local-filepond.labels.fileWaitingForSize'),
            'labelFileSizeNotAvailable' => option('a110.local-filepond.labels.fileSizeNotAvailable'),
            'labelFileLoading' => option('a110.local-filepond.labels.fileLoading'),
            'labelFileLoadError' => option('a110.local-filepond.labels.fileLoadError'),
            'labelFileProcessing' => option('a110.local-filepond.labels.fileProcessing'),
            'labelFileProcessingComplete' => option('a110.local-filepond.labels.fileProcessingComplete'),
            'labelFileProcessingAborted' => option('a110.local-filepond.labels.fileProcessingAborted'),
            'labelFileProcessingError' => option('a110.local-filepond.labels.fileProcessingError'),
            'labelTapToCancel' => option('a110.local-filepond.labels.tapToCancel'),
            'labelTapToRetry' => option('a110.local-filepond.labels.tapToRetry'),
            'labelTapToUndo' => option('a110.local-filepond.labels.tapToUndo'),
            'labelButtonRemoveItem' => option('a110.local-filepond.labels.buttonRemoveItem'),
            'labelButtonAbortItemLoad' => option('a110.local-filepond.labels.buttonAbortItemLoad'),
            'labelButtonRetryItemLoad' => option('a110.local-filepond.labels.buttonRetryItemLoad'),
            'labelButtonAbortItemProcessing' => option('a110.local-filepond.labels.buttonAbortItemProcessing'),
            'labelButtonUndoItemProcessing' => option('a110.local-filepond.labels.buttonUndoItemProcessing'),
            'labelButtonRetryItemProcessing' => option('a110.local-filepond.labels.buttonRetryItemProcessing'),
            'labelButtonProcessItem' => option('a110.local-filepond.labels.buttonProcessItem')
        ];
    }
}