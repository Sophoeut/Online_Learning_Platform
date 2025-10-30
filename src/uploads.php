<?php
/**
 * File Upload Handler
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/validation.php';
require_once __DIR__ . '/helpers.php';

/**
 * Handle file upload
 */
function handleFileUpload($file, $uploadDir = null) {
    if (!$uploadDir) {
        $uploadDir = UPLOAD_PATH;
    }
    
    // Validate file
    $validation = validateFileUpload($file);
    if (!$validation['valid']) {
        return ['success' => false, 'errors' => $validation['errors']];
    }
    
    // Create upload directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            return ['success' => false, 'errors' => ['Failed to create upload directory']];
        }
    }
    
    // Generate unique filename
    $originalName = sanitizeFilename($file['name']);
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    $baseName = pathinfo($originalName, PATHINFO_FILENAME);
    $uniqueName = $baseName . '_' . time() . '_' . generateRandomString(8) . '.' . $extension;
    
    $uploadPath = $uploadDir . $uniqueName;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return ['success' => false, 'errors' => ['Failed to move uploaded file']];
    }
    
    // Set proper permissions
    chmod($uploadPath, 0644);
    
    return [
        'success' => true,
        'filename' => $uniqueName,
        'original_name' => $originalName,
        'path' => $uploadPath,
        'size' => $file['size'],
        'mime_type' => $validation['mime_type'],
        'url' => '/uploads/' . $uniqueName
    ];
}

/**
 * Delete uploaded file
 */
function deleteUploadedFile($filename, $uploadDir = null) {
    if (!$uploadDir) {
        $uploadDir = UPLOAD_PATH;
    }
    
    $filePath = $uploadDir . $filename;
    
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    
    return false;
}

/**
 * Get file info
 */
function getFileInfo($filename, $uploadDir = null) {
    if (!$uploadDir) {
        $uploadDir = UPLOAD_PATH;
    }
    
    $filePath = $uploadDir . $filename;
    
    if (!file_exists($filePath)) {
        return null;
    }
    
    return [
        'filename' => $filename,
        'path' => $filePath,
        'size' => filesize($filePath),
        'mime_type' => mime_content_type($filePath),
        'modified' => filemtime($filePath),
        'url' => '/uploads/' . $filename,
        'formatted_size' => formatFileSize(filesize($filePath))
    ];
}

/**
 * List uploaded files
 */
function listUploadedFiles($uploadDir = null) {
    if (!$uploadDir) {
        $uploadDir = UPLOAD_PATH;
    }
    
    if (!is_dir($uploadDir)) {
        return [];
    }
    
    $files = [];
    $iterator = new DirectoryIterator($uploadDir);
    
    foreach ($iterator as $file) {
        if ($file->isFile() && !$file->isDot()) {
            $files[] = [
                'filename' => $file->getFilename(),
                'size' => $file->getSize(),
                'modified' => $file->getMTime(),
                'formatted_size' => formatFileSize($file->getSize()),
                'url' => '/uploads/' . $file->getFilename()
            ];
        }
    }
    
    // Sort by modification time (newest first)
    usort($files, function($a, $b) {
        return $b['modified'] - $a['modified'];
    });
    
    return $files;
}

/**
 * Clean old files (older than specified days)
 */
function cleanOldFiles($days = 30, $uploadDir = null) {
    if (!$uploadDir) {
        $uploadDir = UPLOAD_PATH;
    }
    
    if (!is_dir($uploadDir)) {
        return 0;
    }
    
    $cutoffTime = time() - ($days * 24 * 60 * 60);
    $deletedCount = 0;
    
    $iterator = new DirectoryIterator($uploadDir);
    
    foreach ($iterator as $file) {
        if ($file->isFile() && !$file->isDot()) {
            if ($file->getMTime() < $cutoffTime) {
                if (unlink($file->getPathname())) {
                    $deletedCount++;
                }
            }
        }
    }
    
    return $deletedCount;
}

/**
 * Validate image and create thumbnail
 */
function processImageUpload($file, $uploadDir = null, $createThumbnail = true) {
    $result = handleFileUpload($file, $uploadDir);
    
    if (!$result['success']) {
        return $result;
    }
    
    // Check if it's an image
    $imageTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($result['mime_type'], $imageTypes)) {
        deleteUploadedFile($result['filename'], $uploadDir);
        return ['success' => false, 'errors' => ['File must be an image']];
    }
    
    if ($createThumbnail) {
        $thumbnailResult = createThumbnail($result['path'], $uploadDir);
        if ($thumbnailResult['success']) {
            $result['thumbnail'] = $thumbnailResult['filename'];
            $result['thumbnail_url'] = $thumbnailResult['url'];
        }
    }
    
    return $result;
}

/**
 * Create thumbnail image
 */
function createThumbnail($imagePath, $uploadDir = null, $width = 200, $height = 200) {
    if (!$uploadDir) {
        $uploadDir = UPLOAD_PATH;
    }
    
    if (!file_exists($imagePath)) {
        return ['success' => false, 'error' => 'Source image not found'];
    }
    
    $imageInfo = getimagesize($imagePath);
    if (!$imageInfo) {
        return ['success' => false, 'error' => 'Invalid image file'];
    }
    
    $mimeType = $imageInfo['mime'];
    
    // Create image resource from source
    switch ($mimeType) {
        case 'image/jpeg':
            $sourceImage = imagecreatefromjpeg($imagePath);
            break;
        case 'image/png':
            $sourceImage = imagecreatefrompng($imagePath);
            break;
        case 'image/gif':
            $sourceImage = imagecreatefromgif($imagePath);
            break;
        default:
            return ['success' => false, 'error' => 'Unsupported image format'];
    }
    
    if (!$sourceImage) {
        return ['success' => false, 'error' => 'Failed to create image resource'];
    }
    
    $sourceWidth = imagesx($sourceImage);
    $sourceHeight = imagesy($sourceImage);
    
    // Calculate thumbnail dimensions while maintaining aspect ratio
    $aspectRatio = $sourceWidth / $sourceHeight;
    
    if ($aspectRatio > 1) {
        // Landscape
        $thumbWidth = $width;
        $thumbHeight = $width / $aspectRatio;
    } else {
        // Portrait or square
        $thumbWidth = $height * $aspectRatio;
        $thumbHeight = $height;
    }
    
    // Create thumbnail image
    $thumbnailImage = imagecreatetruecolor($thumbWidth, $thumbHeight);
    
    // Preserve transparency for PNG and GIF
    if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
        imagealphablending($thumbnailImage, false);
        imagesavealpha($thumbnailImage, true);
        $transparent = imagecolorallocatealpha($thumbnailImage, 255, 255, 255, 127);
        imagefill($thumbnailImage, 0, 0, $transparent);
    }
    
    // Resize image
    imagecopyresampled(
        $thumbnailImage, $sourceImage,
        0, 0, 0, 0,
        $thumbWidth, $thumbHeight,
        $sourceWidth, $sourceHeight
    );
    
    // Generate thumbnail filename
    $pathInfo = pathinfo($imagePath);
    $thumbnailFilename = $pathInfo['filename'] . '_thumb.' . $pathInfo['extension'];
    $thumbnailPath = $uploadDir . $thumbnailFilename;
    
    // Save thumbnail
    $success = false;
    switch ($mimeType) {
        case 'image/jpeg':
            $success = imagejpeg($thumbnailImage, $thumbnailPath, 85);
            break;
        case 'image/png':
            $success = imagepng($thumbnailImage, $thumbnailPath);
            break;
        case 'image/gif':
            $success = imagegif($thumbnailImage, $thumbnailPath);
            break;
    }
    
    // Clean up memory
    imagedestroy($sourceImage);
    imagedestroy($thumbnailImage);
    
    if ($success) {
        return [
            'success' => true,
            'filename' => $thumbnailFilename,
            'path' => $thumbnailPath,
            'url' => '/uploads/' . $thumbnailFilename
        ];
    } else {
        return ['success' => false, 'error' => 'Failed to save thumbnail'];
    }
}