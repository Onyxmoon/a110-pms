<?php

use A110\FilePond\Helper;

// Check authentication
if (!kirby()->user()) {
    return kirby()->response()->json(['error' => 'Unauthorized'], 401);
}

try {
    $request = kirby()->request();
    
    // Get chunk parameters
    $chunkIndex = $request->header('Upload-Offset');
    $chunkSize = $request->header('Upload-Length');
    $fileName = $request->header('Upload-Name');
    $fileId = $request->header('Upload-Id') ?: uniqid();
    
    if (!$fileName || !isset($chunkIndex)) {
        return kirby()->response()->json(['error' => 'Missing chunk parameters'], 400);
    }
    
    $tempDir = Helper::getTempDir();
    $chunkDir = $tempDir . '/chunks/' . $fileId;
    
    if (!is_dir($chunkDir)) {
        mkdir($chunkDir, 0755, true);
    }
    
    // Save chunk
    $chunkFile = $chunkDir . '/chunk_' . $chunkIndex;
    $input = fopen('php://input', 'r');
    $output = fopen($chunkFile, 'w');
    
    stream_copy_to_stream($input, $output);
    
    fclose($input);
    fclose($output);
    
    // Check if all chunks are received
    $expectedChunks = ceil($chunkSize / option('a110.filepond.chunkSize', 1024 * 1024 * 5));
    $receivedChunks = glob($chunkDir . '/chunk_*');
    
    if (count($receivedChunks) >= $expectedChunks) {
        // Merge chunks
        $finalFile = $tempDir . '/' . $fileId . '_' . $fileName;
        $output = fopen($finalFile, 'w');
        
        for ($i = 0; $i < $expectedChunks; $i++) {
            $chunkFile = $chunkDir . '/chunk_' . $i;
            if (file_exists($chunkFile)) {
                $input = fopen($chunkFile, 'r');
                stream_copy_to_stream($input, $output);
                fclose($input);
                unlink($chunkFile);
            }
        }
        
        fclose($output);
        rmdir($chunkDir);
        
        // Validate merged file
        $validation = Helper::validateFile([
            'name' => $fileName,
            'size' => filesize($finalFile),
            'type' => mime_content_type($finalFile)
        ]);
        
        if (!$validation['valid']) {
            unlink($finalFile);
            return kirby()->response()->json(['error' => implode(', ', $validation['errors'])], 400);
        }
        
        return kirby()->response()->json([
            'id' => $fileId,
            'filename' => $fileName,
            'size' => filesize($finalFile)
        ]);
    }
    
    return kirby()->response()->json(['success' => true]);
    
} catch (Exception $e) {
    return kirby()->response()->json(['error' => $e->getMessage()], 500);
}