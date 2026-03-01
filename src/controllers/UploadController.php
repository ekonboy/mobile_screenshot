<?php
require_once __DIR__ . '/../models/Image.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../core/ImageProcessor.php';
require_once __DIR__ . '/../../config/app.php';

class UploadController {
    private $imageModel;
    private $categoryModel;
    private $imageProcessor;
    
    public function __construct() {
        $this->imageModel = new Image();
        $this->categoryModel = new Category();
        $this->imageProcessor = new ImageProcessor();
    }
    
    public function index() {
        if (AppConfig::isMobile()) {
            require_once __DIR__ . '/../views/mobile/upload.php';
        } else {
            header('Location: /mobile_screenshot/gallery.php');
            exit;
        }
    }
    
    public function upload() {
        header('Content-Type: application/json');
        
        try {
            if (!isset($_FILES['images']) || empty($_FILES['images']['name'][0])) {
                throw new Exception('No files uploaded');
            }
            
            $files = $this->reArrayFiles($_FILES['images']);
            $batchId = $this->generateBatchId();
            $uploadedImages = [];
            $errors = [];
            
            $uploadDir = AppConfig::getStoragePath('uploads');
            $thumbDir = AppConfig::getStoragePath('thumbs');
            
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            if (!is_dir($thumbDir)) {
                mkdir($thumbDir, 0755, true);
            }
            
            foreach ($files as $index => $file) {
                try {
                    $imageInfo = $this->imageProcessor->validateImage($file);
                    $filename = $this->imageProcessor->generateFilename($file['name']);
                    
                    $uploadPath = $uploadDir . '/' . $filename;
                    $thumbPath = $thumbDir . '/' . $filename;
                    
                    $this->imageProcessor->convertToWebP($file['tmp_name'], $uploadPath);
                    $this->imageProcessor->createThumbnail($uploadPath, $thumbPath);
                    
                    $dimensions = $this->imageProcessor->getImageDimensions($uploadPath);
                    $fileSize = filesize($uploadPath);
                    
                    $imageData = [
                        'original_name' => $file['name'],
                        'filename' => $filename,
                        'file_path' => $uploadPath,
                        'thumb_path' => $thumbPath,
                        'file_size' => $fileSize,
                        'mime_type' => $dimensions['mime_type'],
                        'width' => $dimensions['width'],
                        'height' => $dimensions['height'],
                        'category_id' => null,
                        'upload_batch' => $batchId
                    ];
                    
                    $imageId = $this->imageModel->create($imageData);
                    
                    $uploadedImages[] = [
                        'id' => $imageId,
                        'filename' => $filename,
                        'original_name' => $file['name'],
                        'size' => $fileSize,
                        'url' => AppConfig::getPublicPath('uploads') . '/' . date('Y') . '/' . date('m') . '/' . $filename,
                        'thumb_url' => AppConfig::getPublicPath('thumbs') . '/' . date('Y') . '/' . date('m') . '/' . $filename
                    ];
                    
                    unlink($file['tmp_name']);
                    
                } catch (Exception $e) {
                    $errors[] = [
                        'file' => $file['name'],
                        'error' => $e->getMessage()
                    ];
                }
            }
            
            echo json_encode([
                'success' => true,
                'batch_id' => $batchId,
                'uploaded' => $uploadedImages,
                'errors' => $errors,
                'total_uploaded' => count($uploadedImages),
                'total_errors' => count($errors)
            ]);
            
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    private function reArrayFiles($files) {
        $reArrayed = [];
        $fileCount = count($files['name']);
        $fileKeys = array_keys($files);
        
        for ($i = 0; $i < $fileCount; $i++) {
            foreach ($fileKeys as $key) {
                $reArrayed[$i][$key] = $files[$key][$i];
            }
        }
        
        return $reArrayed;
    }
    
    private function generateBatchId() {
        return date('YmdHis') . substr(md5(uniqid()), 0, 4);
    }
}
