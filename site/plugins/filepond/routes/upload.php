<?php

use A110\FilePond\Helper;

// Check authentication
if (!kirby()->user()) {
    return kirby()->response()->json(['error' => 'Unauthorized'], 401);
}

try {
    $request = kirby()->request();
    
    // Check if this is a chunked upload initialization request
    $uploadLength = $request->header('Upload-Length');
    if ($uploadLength && empty($_FILES)) {
        // This is a chunk transfer ID request
        $uploadName = $request->header('Upload-Name') ?: 'file';
        
        // Generate unique transfer ID
        $transferId = uniqid();
        $transferDir = Helper::getTempDir() . '/chunks/' . $transferId;
        
        if (!is_dir($transferDir)) {
            mkdir($transferDir, 0755, true);
        }
        
        // Store metadata
        file_put_contents($transferDir . '/meta.json', json_encode([
            'transferId' => $transferId,
            'uploadLength' => intval($uploadLength),
            'uploadName' => $uploadName,
            'createdAt' => time(),
            'chunks' => []
        ]));
        
        // Return transfer ID as plain text
        return kirby()->response()->body($transferId)->code(200)->type('text/plain');
    }
    
    $upload = null;
    
    // Handle file uploads directly from $_FILES 
    // This is necessary because the HTML form uses name="file[]" which creates arrays
    if (!empty($_FILES)) {
        $firstFileKey = array_keys($_FILES)[0];
        $fileInfo = $_FILES[$firstFileKey];
        
        // Handle arrays (from name="file[]") by taking the first file
        if (is_array($fileInfo['name'])) {
            $fileName = $fileInfo['name'][0];
            $tmpName = $fileInfo['tmp_name'][0];
            $fileSize = $fileInfo['size'][0];
            $fileType = $fileInfo['type'][0];
            $fileError = $fileInfo['error'][0];
        } else {
            $fileName = $fileInfo['name'];
            $tmpName = $fileInfo['tmp_name'];
            $fileSize = $fileInfo['size'];
            $fileType = $fileInfo['type'];
            $fileError = $fileInfo['error'];
        }
        
        if ($fileError === 0 && is_uploaded_file($tmpName)) {
            $upload = (object)[
                'name' => $fileName,
                'size' => $fileSize,
                'type' => $fileType,
                'tmp_name' => $tmpName,
                'error' => $fileError
            ];
        }
    }
    
    if (!$upload || $upload->error !== 0) {
        return kirby()->response()->json(['error' => 'No valid file uploaded'])->code(400);
    }
    
    // Validate file
    $validation = Helper::validateFile([
        'name' => $upload->name,
        'size' => $upload->size,
        'type' => $upload->type
    ]);
    
    if (!$validation['valid']) {
        return kirby()->response()->json(['error' => implode(', ', $validation['errors'])])->code(400);
    }
    
    // Store file temporarily with unique name
    $tempDir = Helper::getTempDir();
    $uniqueId = uniqid();
    $filename = $uniqueId . '_' . $upload->name;
    $tempPath = $tempDir . '/' . $filename;
    
    if (move_uploaded_file($upload->tmp_name, $tempPath)) {
        return kirby()->response()->body($uniqueId)->type('text/plain');
    }
    
    return kirby()->response()->json(['error' => 'Failed to save file'])->code(500);
    
} catch (Exception $e) {
    return kirby()->response()->json(['error' => $e->getMessage()])->code(500);
}