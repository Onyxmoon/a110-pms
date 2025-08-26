<?php

use A110\FilePond\Helper;

if (!kirby()->user()) {
    return kirby()->response()->json(['error' => 'Unauthorized'], 401);
}

// Try to get file ID from URL parameter first
$fileId = kirby()->request()->path()->last();

// If no file ID in URL, try to get it from JSON payload
if (!$fileId || $fileId === 'upload') {
    $input = kirby()->request()->data();
    $fileId = $input['id'] ?? null;
}

if (!$fileId) {
    return kirby()->response()->json(['error' => 'No file ID provided'], 400);
}

$tempDir = Helper::getTempDir();

// Find and remove temp file
$files = glob($tempDir . '/' . $fileId . '_*');
foreach ($files as $file) {
    @unlink($file);
}

return kirby()->response()->json(['success' => true]);