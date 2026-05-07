<?php
require_once 'db.php';

class UploadHandler {
    private $upload_dir = 'uploads/';
    private $max_file_size = 5242880; // 5MB
    private $allowed_types = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'application/pdf' => 'pdf'
    ];
    
    public function __construct() {
        // Create uploads directory if it doesn't exist
        if (!file_exists($this->upload_dir)) {
            mkdir($this->upload_dir, 0755, true);
        }
    }
    
    public function uploadFile($file, $user_id = null) {
        // Check if file was uploaded without errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [
                'success' => false,
                'error' => $this->getUploadErrorMessage($file['error'])
            ];
        }
        
        // Validate file size
        if ($file['size'] > $this->max_file_size) {
            return [
                'success' => false,
                'error' => 'File size must be less than ' . $this->formatFileSize($this->max_file_size)
            ];
        }
        
        // Validate file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!array_key_exists($mime_type, $this->allowed_types)) {
            return [
                'success' => false,
                'error' => 'Invalid file type. Allowed types: JPG, PNG, GIF, PDF'
            ];
        }
        
        // Generate unique filename
        $extension = $this->allowed_types[$mime_type];
        $filename = $this->generateUniqueFilename($extension, $user_id);
        $filepath = $this->upload_dir . $filename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            // Log the upload
            $this->logUpload($filename, $filepath, $file['size'], $user_id);
            
            return [
                'success' => true,
                'filename' => $filename,
                'filepath' => $filepath,
                'filesize' => $file['size']
            ];
        } else {
            return [
                'success' => false,
                'error' => 'Failed to save file. Please try again.'
            ];
        }
    }
    
    public function deleteFile($filename) {
        $filepath = $this->upload_dir . $filename;
        
        if (file_exists($filepath)) {
            // Log deletion
            $this->logDeletion($filename);
            
            // Delete file
            if (unlink($filepath)) {
                return ['success' => true];
            }
        }
        
        return ['success' => false, 'error' => 'File not found'];
    }
    
    public function getFileInfo($filename) {
        $filepath = $this->upload_dir . $filename;
        
        if (file_exists($filepath)) {
            return [
                'filename' => $filename,
                'filepath' => $filepath,
                'size' => filesize($filepath),
                'mime_type' => mime_content_type($filepath),
                'created' => date("Y-m-d H:i:s", filectime($filepath)),
                'url' => $filepath
            ];
        }
        
        return null;
    }
    
    public function getUserUploads($user_id) {
        $uploads = [];
        $pattern = $this->upload_dir . "user_{$user_id}_*";
        $files = glob($pattern);
        
        foreach ($files as $file) {
            if (is_file($file)) {
                $uploads[] = [
                    'filename' => basename($file),
                    'filepath' => $file,
                    'size' => filesize($file),
                    'created' => date("Y-m-d H:i:s", filectime($file))
                ];
            }
        }
        
        return $uploads;
    }
    
    public function cleanOldUploads($days = 30) {
        $files = glob($this->upload_dir . "*");
        $deleted = 0;
        $now = time();
        
        foreach ($files as $file) {
            if (is_file($file)) {
                $file_age = $now - filectime($file);
                $days_old = $file_age / (60 * 60 * 24);
                
                if ($days_old > $days) {
                    if (unlink($file)) {
                        $deleted++;
                    }
                }
            }
        }
        
        return $deleted;
    }
    
    private function generateUniqueFilename($extension, $user_id = null) {
        $prefix = $user_id ? "user_{$user_id}_" : "anonymous_";
        $timestamp = date('Ymd_His');
        $random = bin2hex(random_bytes(8));
        return $prefix . $timestamp . '_' . $random . '.' . $extension;
    }
    
    private function getUploadErrorMessage($error_code) {
        switch ($error_code) {
            case UPLOAD_ERR_INI_SIZE:
                return "File exceeds upload_max_filesize directive";
            case UPLOAD_ERR_FORM_SIZE:
                return "File exceeds MAX_FILE_SIZE directive";
            case UPLOAD_ERR_PARTIAL:
                return "File was only partially uploaded";
            case UPLOAD_ERR_NO_FILE:
                return "No file was uploaded";
            case UPLOAD_ERR_NO_TMP_DIR:
                return "Missing temporary folder";
            case UPLOAD_ERR_CANT_WRITE:
                return "Failed to write file to disk";
            case UPLOAD_ERR_EXTENSION:
                return "File upload stopped by extension";
            default:
                return "Unknown upload error";
        }
    }
    
    private function formatFileSize($bytes) {
        if ($bytes === 0) return '0 Bytes';
        $k = 1024;
        $sizes = ['Bytes', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes) / log($k));
        return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
    }
    
    private function logUpload($filename, $filepath, $size, $user_id) {
        $log_entry = date('Y-m-d H:i:s') . " | USER: " . ($user_id ?? 'GUEST') . " | FILE: $filename | SIZE: $size bytes | PATH: $filepath\n";
        file_put_contents($this->upload_dir . 'upload_log.txt', $log_entry, FILE_APPEND);
    }
    
    private function logDeletion($filename) {
        $log_entry = date('Y-m-d H:i:s') . " | DELETED: $filename\n";
        file_put_contents($this->upload_dir . 'deletion_log.txt', $log_entry, FILE_APPEND);
    }
    
    public function scanFiles($user_id = null) {
        $files = [];
        $pattern = $user_id ? $this->upload_dir . "user_{$user_id}_*" : $this->upload_dir . "*";
        $glob_files = glob($pattern);
        
        foreach ($glob_files as $file) {
            if (is_file($file) && !in_array(basename($file), ['upload_log.txt', 'deletion_log.txt'])) {
                $files[] = [
                    'name' => basename($file),
                    'path' => $file,
                    'size' => filesize($file),
                    'modified' => date("Y-m-d H:i:s", filemtime($file)),
                    'extension' => pathinfo($file, PATHINFO_EXTENSION)
                ];
            }
        }
        
        return $files;
    }
}
?>