<?php
class FileHandler {
    private $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    private $maxFileSize = 5242880; // 5MB
    
    public function uploadFile($file, $uploadDir, $prefix = '') {
        $errors = [];
        
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['success' => false, 'error' => 'No file uploaded'];
        }
        
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'Upload error: ' . $this->getUploadError($file['error'])];
        }
        
        if ($file['size'] > $this->maxFileSize) {
            return ['success' => false, 'error' => 'File size exceeds maximum limit (5MB)'];
        }
        
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($fileExtension, $this->allowedExtensions)) {
            return ['success' => false, 'error' => 'File type not allowed. Allowed: ' . implode(', ', $this->allowedExtensions)];
        }
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = $prefix . '_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $fileExtension;
        // Normalize path for cross-platform compatibility
        $filePath = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . $fileName;
        
        // Use copy() + unlink() for better cross-platform compatibility
        // move_uploaded_file() can fail on some Windows setups
        if (!copy($file['tmp_name'], $filePath)) {
            return ['success' => false, 'error' => 'Failed to save uploaded file'];
        }
        
        // Try to delete temp file (it will be cleaned up by PHP anyway)
        @unlink($file['tmp_name']);
        
        return ['success' => true, 'filename' => $fileName, 'path' => $filePath, 'url' => 'uploads/' . basename($uploadDir) . '/' . $fileName];
    }
    
    public function deleteFile($filePath) {
        if (file_exists($filePath)) {
            if (unlink($filePath)) {
                return ['success' => true, 'message' => 'File deleted'];
            }
        }
        return ['success' => false, 'error' => 'Could not delete file'];
    }
    
    public function resizeImage($filePath, $maxWidth = 800, $maxHeight = 600) {
        if (!extension_loaded('gd')) {
            return ['success' => false, 'error' => 'GD library not installed'];
        }
        
        $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        switch ($fileExtension) {
            case 'jpg':
            case 'jpeg':
                $img = imagecreatefromjpeg($filePath);
                break;
            case 'png':
                $img = imagecreatefrompng($filePath);
                break;
            case 'gif':
                $img = imagecreatefromgif($filePath);
                break;
            default:
                return ['success' => false, 'error' => 'Unsupported image format'];
        }
        
        if (!$img) {
            return ['success' => false, 'error' => 'Could not load image'];
        }
        
        $width = imagesx($img);
        $height = imagesy($img);
        
        $ratio = min($maxWidth / $width, $maxHeight / $height);
        
        if ($ratio >= 1) {
            return ['success' => true, 'message' => 'Image is already optimized'];
        }
        
        $newWidth = $width * $ratio;
        $newHeight = $height * $ratio;
        
        $newImg = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($newImg, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        
        switch ($fileExtension) {
            case 'jpg':
            case 'jpeg':
                imagejpeg($newImg, $filePath, 90);
                break;
            case 'png':
                imagepng($newImg, $filePath);
                break;
            case 'gif':
                imagegif($newImg, $filePath);
                break;
        }
        
        imagedestroy($img);
        imagedestroy($newImg);
        
        return ['success' => true, 'message' => 'Image resized successfully'];
    }
    
    private function getUploadError($errorCode) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file',
            UPLOAD_ERR_EXTENSION => 'Upload stopped by extension'
        ];
        
        return $errors[$errorCode] ?? 'Unknown upload error';
    }
}
?>
