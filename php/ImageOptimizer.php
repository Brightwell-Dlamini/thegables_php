<?php
class ImageOptimizer {
    private $config;
    
    public function __construct() {
        $this->config = require __DIR__ . '/../config/image_config.php';
    }
    
    public function optimizeImage($file_path, $output_path = null) {
        if (!in_array(pathinfo($file_path, PATHINFO_EXTENSION), $this->config['allowed_types'])) {
            throw new Exception('Invalid image type');
        }
        
        // Get image dimensions
        list($width, $height) = getimagesize($file_path);
        
        // Create image resource
        $image = $this->createImageResource($file_path);
        
        // Optimize image
        $this->optimize($image, $width, $height);
        
        // Save optimized image
        $output_path = $output_path ?? $file_path;
        $this->saveImage($image, $output_path);
        
        // Clean up
        imagedestroy($image);
        
        return $output_path;
    }
    
    public function createThumbnails($file_path) {
        list($width, $height) = getimagesize($file_path);
        
        foreach ($this->config['sizes'] as $size => $dimensions) {
            $new_width = $dimensions['width'];
            $new_height = $dimensions['height'];
            
            if ($dimensions['crop']) {
                list($new_width, $new_height) = $this->calculateCropDimensions($width, $height, $new_width, $new_height);
            }
            
            $image = $this->createImageResource($file_path);
            $thumb = imagecreatetruecolor($new_width, $new_height);
            
            // Preserve transparency for PNG/GIF
            if (pathinfo($file_path, PATHINFO_EXTENSION) === 'png') {
                imagealphablending($thumb, false);
                imagesavealpha($thumb, true);
                $transparent = imagecolorallocatealpha($thumb, 255, 255, 255, 127);
                imagefilledrectangle($thumb, 0, 0, $new_width, $new_height, $transparent);
            }
            
            imagecopyresampled($thumb, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            
            $output_path = $this->getThumbnailPath($file_path, $size);
            $this->saveImage($thumb, $output_path);
            
            imagedestroy($thumb);
            imagedestroy($image);
        }
    }
    
    private function createImageResource($file_path) {
        $extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
        
        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                return imagecreatefromjpeg($file_path);
            case 'png':
                return imagecreatefrompng($file_path);
            case 'gif':
                return imagecreatefromgif($file_path);
            default:
                throw new Exception('Unsupported image format');
        }
    }
    
    private function optimize(&$image, $width, $height) {
        // Apply sharpening
        imageconvolution($image, 
            [[-1, -1, -1],
             [-1, 16, -1],
             [-1, -1, -1]],
            8,
            0
        );
        
        // Apply compression
        $this->applyCompression($image, $width, $height);
    }
    
    private function applyCompression($image, $width, $height) {
        $extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
        
        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                imagejpeg($image, null, $this->config['quality']);
                break;
            case 'png':
                imagepng($image, null, 9); // PNG quality (0-9)
                break;
            case 'gif':
                imagegif($image, null);
                break;
        }
    }
    
    private function saveImage($image, $output_path) {
        $extension = strtolower(pathinfo($output_path, PATHINFO_EXTENSION));
        
        // Create directory if it doesn't exist
        $dir = dirname($output_path);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        
        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                imagejpeg($image, $output_path, $this->config['quality']);
                break;
            case 'png':
                imagepng($image, $output_path, 9);
                break;
            case 'gif':
                imagegif($image, $output_path);
                break;
            default:
                throw new Exception('Unsupported image format');
        }
    }
    
    private function calculateCropDimensions($width, $height, $new_width, $new_height) {
        $aspect_ratio = $width / $height;
        $new_aspect_ratio = $new_width / $new_height;
        
        if ($aspect_ratio > $new_aspect_ratio) {
            $crop_width = $new_width;
            $crop_height = $new_width / $aspect_ratio;
        } else {
            $crop_width = $new_height * $aspect_ratio;
            $crop_height = $new_height;
        }
        
        return [$crop_width, $crop_height];
    }
    
    private function getThumbnailPath($file_path, $size) {
        $info = pathinfo($file_path);
        $filename = $info['filename'];
        $extension = $info['extension'];
        
        return $this->config['upload_dir'] . $filename . '_' . $size . '.' . $extension;
    }
}
