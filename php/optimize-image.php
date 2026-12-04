<?php
require_once __DIR__ . '/ImageOptimizer.php';

header('Content-Type: application/json');

try {
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('No file uploaded');
    }

    $optimizer = new ImageOptimizer();
    
    // Get file info
    $file = $_FILES['image'];
    $temp_path = $file['tmp_name'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Validate file size
    if ($file['size'] > $optimizer->config['max_size'] * 1024) {
        throw new Exception('File too large');
    }
    
    // Validate file type
    if (!in_array($extension, $optimizer->config['allowed_types'])) {
        throw new Exception('Invalid file type');
    }
    
    // Create unique filename
    $filename = uniqid() . '.' . $extension;
    $upload_path = $optimizer->config['upload_dir'] . $filename;
    
    // Move and optimize image
    if (move_uploaded_file($temp_path, $upload_path)) {
        $optimizer->optimizeImage($upload_path);
        $optimizer->createThumbnails($upload_path);
        
        // Return optimized image path
        $response = [
            'success' => true,
            'original' => $upload_path,
            'thumbnails' => $optimizer->getThumbnails($upload_path)
        ];
    } else {
        throw new Exception('Failed to move uploaded file');
    }
    
    echo json_encode($response);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
