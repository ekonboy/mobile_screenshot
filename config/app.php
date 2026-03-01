<?php
class AppConfig {
    const APP_NAME = 'Mobile Screenshot';
    const APP_VERSION = '1.0.0';
    const BASE_URL = '/mobile_screenshot';
    const UPLOAD_MAX_SIZE = 10485760; // 10MB
    const THUMBNAIL_WIDTH = 300;
    const THUMBNAIL_HEIGHT = 300;
    const MAX_IMAGE_WIDTH = 1920;
    const WEBP_QUALITY = 80;
    
    public static function getStoragePath($type = 'uploads') {
        // Usar rutas absolutas para servidor
        $base_path = dirname(__DIR__) . '/storage';
        $year = date('Y');
        $month = date('m');
        
        return "{$base_path}/{$type}/{$year}/{$month}";
    }
    
    public static function getPublicPath($type = 'uploads') {
        // Ajustar para servidor con HTTPS
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return "{$protocol}://{$host}/mobile_screenshot/storage/{$type}";
    }
    
    public static function isMobile() {
        $userAgent = $_SERVER["HTTP_USER_AGENT"] ?? '';
        if (empty($userAgent)) {
            return false;
        }
        return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $userAgent);
    }
}
