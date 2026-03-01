<?php
require_once __DIR__ . '/../../config/app.php';

class ImageProcessor {
    private $maxFileSize;
    private $thumbnailWidth;
    private $thumbnailHeight;
    private $maxImageWidth;
    private $webpQuality;
    
    public function __construct() {
        $this->maxFileSize = AppConfig::UPLOAD_MAX_SIZE;
        $this->thumbnailWidth = AppConfig::THUMBNAIL_WIDTH;
        $this->thumbnailHeight = AppConfig::THUMBNAIL_HEIGHT;
        $this->maxImageWidth = AppConfig::MAX_IMAGE_WIDTH;
        $this->webpQuality = AppConfig::WEBP_QUALITY;
    }
    
    public function validateImage($file) {
        if ($file['size'] > $this->maxFileSize) {
            throw new Exception("File too large. Maximum size: " . ($this->maxFileSize / 1024 / 1024) . "MB");
        }
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            throw new Exception("Invalid file type. Only JPG, PNG, and WebP are allowed.");
        }
        
        $imageInfo = getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            throw new Exception("Invalid image file.");
        }
        
        return $imageInfo;
    }
    
    public function generateFilename($originalName) {
        $date = date('d_m_Y');
        $random = substr(md5(uniqid()), 0, 6);
        $cleanName = preg_replace('/[^a-zA-Z0-9\-]/', '-', pathinfo($originalName, PATHINFO_FILENAME));
        $cleanName = preg_replace('/-+/', '-', $cleanName);
        $cleanName = strtolower(trim($cleanName, '-'));
        
        return "{$date}-{$cleanName}-{$random}.webp";
    }
    
    public function convertToWebP($source, $destination, $quality = null) {
        $quality = $quality ?? $this->webpQuality;
        
        $imageInfo = getimagesize($source);
        $mime = $imageInfo['mime'];
        
        switch ($mime) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($source);
                break;
            case 'image/png':
                $image = imagecreatefrompng($source);
                break;
            case 'image/webp':
                $image = imagecreatefromwebp($source);
                break;
            default:
                throw new Exception("Unsupported image format: {$mime}");
        }
        
        if ($image === false) {
            throw new Exception("Failed to create image from source.");
        }
        
        $width = imagesx($image);
        $height = imagesy($image);
        
        if ($width > $this->maxImageWidth) {
            $newHeight = (int)(($this->maxImageWidth / $width) * $height);
            $resized = imagescale($image, $this->maxImageWidth, $newHeight, IMG_BICUBIC);
            if ($resized !== false) {
                imagedestroy($image);
                $image = $resized;
            }
        }
        
        $result = imagewebp($image, $destination, $quality);
        imagedestroy($image);
        
        if (!$result) {
            throw new Exception("Failed to convert image to WebP.");
        }
        
        return true;
    }
    
    public function createThumbnail($source, $destination, $width = null, $height = null) {
        $width = $width ?? $this->thumbnailWidth;
        $height = $height ?? $this->thumbnailHeight;
        
        $imageInfo = getimagesize($source);
        $sourceWidth = $imageInfo[0];
        $sourceHeight = $imageInfo[1];
        $mime = $imageInfo['mime'];
        
        switch ($mime) {
            case 'image/jpeg':
                $sourceImage = imagecreatefromjpeg($source);
                break;
            case 'image/png':
                $sourceImage = imagecreatefrompng($source);
                break;
            case 'image/webp':
                $sourceImage = imagecreatefromwebp($source);
                break;
            default:
                throw new Exception("Unsupported image format: {$mime}");
        }
        
        if ($sourceImage === false) {
            throw new Exception("Failed to create image from source.");
        }
        
        $aspectRatio = $sourceWidth / $sourceHeight;
        
        if ($width / $height > $aspectRatio) {
            $newWidth = (int)($height * $aspectRatio);
            $newHeight = $height;
        } else {
            $newWidth = $width;
            $newHeight = (int)($width / $aspectRatio);
        }
        
        $thumbnail = imagecreatetruecolor($width, $height);
        $transparentColor = imagecolorallocatealpha($thumbnail, 0, 0, 0, 127);
        imagefill($thumbnail, 0, 0, $transparentColor);
        imagealphablending($thumbnail, false);
        imagesavealpha($thumbnail, true);
        
        $destX = (int)(($width - $newWidth) / 2);
        $destY = (int)(($height - $newHeight) / 2);
        
        imagecopyresampled($thumbnail, $sourceImage, $destX, $destY, 0, 0, $newWidth, $newHeight, $sourceWidth, $sourceHeight);
        
        $result = imagewebp($thumbnail, $destination, $this->webpQuality);
        
        imagedestroy($sourceImage);
        imagedestroy($thumbnail);
        
        if (!$result) {
            throw new Exception("Failed to create thumbnail.");
        }
        
        return true;
    }
    
    public function getImageDimensions($source) {
        $imageInfo = getimagesize($source);
        if ($imageInfo === false) {
            throw new Exception("Failed to get image dimensions.");
        }
        
        return [
            'width' => $imageInfo[0],
            'height' => $imageInfo[1],
            'mime_type' => $imageInfo['mime']
        ];
    }
}
