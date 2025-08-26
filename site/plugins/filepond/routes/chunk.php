<?php

use A110\FilePond\Helper;

// Check authentication
if (!kirby()->user()) {
    return kirby()->response()->json(['error' => 'Unauthorized'], 401);
}

$request = kirby()->request();
$method = $request->method();

try {
    if ($method === 'POST') {
        // Step 1: FilePond requests a transfer ID
        $uploadLength = $request->header('Upload-Length');
        $uploadName = $request->header('Upload-Name') ?: 'file';
        
        if (!$uploadLength) {
            return kirby()->response()->json(['error' => 'Upload-Length header required'], 400);
        }
        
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
            'createdAt' => time(),
            'chunks' => []
        ]));
        
        // Return transfer ID as plain text
        return kirby()->response()->body($transferId)->type('text/plain');

    } elseif ($method === 'PATCH') {
        // Step 2: FilePond sends chunk data
        $transferId = kirby()->request()->path()->last();
        $uploadOffset = $request->header('Upload-Offset');
        $uploadLength = $request->header('Upload-Length');
        $uploadName = $request->header('Upload-Name');
        
        if (!$transferId || !is_numeric($uploadOffset)) {
            return kirby()->response()->json(['error' => 'Invalid transfer parameters'], 400);
        }
        
        $transferDir = Helper::getTempDir() . '/chunks/' . $transferId;
        $metaFile = $transferDir . '/meta.json';
        
        if (!file_exists($metaFile)) {
            return kirby()->response()->json(['error' => 'Transfer not found'], 404);
        }
        
        $meta = json_decode(file_get_contents($metaFile), true);
        $uploadOffset = intval($uploadOffset);
        
        // Save chunk data
        $chunkFile = $transferDir . '/chunk_' . $uploadOffset;
        $input = fopen('php://input', 'r');
        $output = fopen($chunkFile, 'w');
        
        $bytesWritten = stream_copy_to_stream($input, $output);
        
        fclose($input);
        fclose($output);
        
        // Update metadata
        $meta['chunks'][$uploadOffset] = $bytesWritten;
        file_put_contents($metaFile, json_encode($meta));
        
        // Check if upload is complete
        $totalBytesReceived = array_sum($meta['chunks']);
        if ($totalBytesReceived >= $meta['uploadLength']) {
            // Merge all chunks into final file
            $finalFile = Helper::getTempDir() . '/' . $transferId . '_' . $uploadName;
            $output = fopen($finalFile, 'w');
            
            // Sort chunks by offset and merge
            ksort($meta['chunks']);
            foreach (array_keys($meta['chunks']) as $offset) {
                $chunkFile = $transferDir . '/chunk_' . $offset;
                if (file_exists($chunkFile)) {
                    $input = fopen($chunkFile, 'r');
                    stream_copy_to_stream($input, $output);
                    fclose($input);
                    unlink($chunkFile);
                }
            }
            
            fclose($output);
            
            // Get file size before validation
            $finalFileSize = filesize($finalFile);
            
            // Validate final file
            $validation = Helper::validateFile([
                'name' => $uploadName,
                'size' => $finalFileSize,
                'type' => mime_content_type($finalFile)
            ]);
            
            if (!$validation['valid']) {
                unlink($finalFile);
                return kirby()->response()->json(['error' => implode(', ', $validation['errors'])], 400);
            }
            
            // Cleanup transfer directory
            unlink($metaFile);
            rmdir($transferDir);
        }
        
        // Always return 204 for PATCH (even when complete)
        return kirby()->response()->code(204);
        
    } elseif ($method === 'HEAD') {
        // Step 3: FilePond requests upload status (for resume functionality)
        $transferId = kirby()->request()->path()->last();
        $transferDir = Helper::getTempDir() . '/chunks/' . $transferId;
        $metaFile = $transferDir . '/meta.json';
        
        if (!file_exists($metaFile)) {
            return kirby()->response()->code(404);
        }
        
        $meta = json_decode(file_get_contents($metaFile), true);
        $totalBytesReceived = array_sum($meta['chunks']);
        
        // Return next expected offset
        return kirby()->response()->code(200)->header('Upload-Offset', $totalBytesReceived);
    }
    
    return kirby()->response()->json(['error' => 'Method not allowed'])->code(405);
    
} catch (Exception $e) {
    return kirby()->response()->json(['error' => $e->getMessage()])->code(500);
}