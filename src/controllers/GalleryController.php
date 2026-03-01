<?php
require_once __DIR__ . '/../models/Image.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../../config/app.php';

class GalleryController {
    private $imageModel;
    private $categoryModel;
    
    public function __construct() {
        $this->imageModel = new Image();
        $this->categoryModel = new Category();
    }
    
    public function index() {
        if (AppConfig::isMobile()) {
            header('Location: /mobile_screenshot/');
            exit;
        }
        
        $categoryId = $_GET['category'] ?? null;
        $search = $_GET['search'] ?? null;
        $batch = $_GET['batch'] ?? null;
        $filter = $_GET['filter'] ?? null;
        
        $images = [];
        $categories = $this->categoryModel->getWithImageCount();
        $stats = $this->imageModel->getStats();
        
        // Pasar el modelo a la vista
        $imageModel = $this->imageModel;
        
        if ($batch) {
            $images = $this->imageModel->getByBatch($batch);
        } elseif ($search) {
            $images = $this->imageModel->search($search);
        } elseif ($categoryId === 'uncategorized') {
            $images = $this->imageModel->getUncategorized();
        } elseif ($categoryId && is_numeric($categoryId)) {
            $images = $this->imageModel->getByCategory($categoryId);
        } elseif ($filter === 'recent') {
            $images = $this->imageModel->getRecent(7, 50);
        } else {
            $images = $this->imageModel->getAll();
        }
        
        require_once __DIR__ . '/../views/desktop/gallery.php';
    }
    
    public function updateCategory() {
        header('Content-Type: application/json');
        
        try {
            $imageIdsRaw = $_POST['image_ids'] ?? '';
            $categoryId = $_POST['category_id'] ?? null;
            
            // Convertir string "1,2,3" a array [1, 2, 3]
            if (is_string($imageIdsRaw)) {
                $imageIds = array_filter(explode(',', $imageIdsRaw), function($id) {
                    return is_numeric(trim($id));
                });
                $imageIds = array_map('intval', $imageIds);
            } else {
                $imageIds = $imageIdsRaw;
            }
            
            if (empty($imageIds)) {
                throw new Exception('No images selected');
            }
            
            $result = $this->imageModel->updateCategory($imageIds, $categoryId);
            
            echo json_encode([
                'success' => true,
                'updated' => $result
            ]);
            
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    public function delete() {
        header('Content-Type: application/json');
        
        try {
            $imageIdsRaw = $_POST['image_ids'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // Verificar contraseña
            if ($password !== 'PON_AQUI_TU_PASSWORD_DE_BORRADO') {
                throw new Exception('Contraseña incorrecta');
            }
            
            // Convertir string "1,2,3" a array [1, 2, 3]
            if (is_string($imageIdsRaw)) {
                $imageIds = array_filter(explode(',', $imageIdsRaw), function($id) {
                    return is_numeric(trim($id));
                });
                $imageIds = array_map('intval', $imageIds);
            } else {
                $imageIds = $imageIdsRaw;
            }
            
            if (empty($imageIds)) {
                throw new Exception('No images selected');
            }
            
            $images = [];
            foreach ($imageIds as $imageId) {
                $image = $this->imageModel->getById($imageId);
                if ($image) {
                    $images[] = $image;
                }
            }
            
            $result = $this->imageModel->delete($imageIds);
            
            foreach ($images as $image) {
                if (file_exists($image['file_path'])) {
                    unlink($image['file_path']);
                }
                if (file_exists($image['thumb_path'])) {
                    unlink($image['thumb_path']);
                }
            }
            
            echo json_encode([
                'success' => true,
                'deleted' => $result
            ]);
            
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    public function getStats() {
        header('Content-Type: application/json');
        
        try {
            $overallStats = $this->imageModel->getStats();
            $categoryStats = $this->categoryModel->getWithImageCount();
            
            echo json_encode([
                'success' => true,
                'overall' => $overallStats,
                'categories' => $categoryStats
            ]);
            
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
}
