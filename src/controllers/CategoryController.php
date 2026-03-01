<?php
require_once __DIR__ . '/../models/Category.php';

class CategoryController {
    private $categoryModel;
    
    public function __construct() {
        $this->categoryModel = new Category();
    }
    
    public function create() {
        header('Content-Type: application/json');
        
        try {
            $name = trim($_POST['name'] ?? '');
            
            if (empty($name)) {
                throw new Exception('Category name is required');
            }
            
            $categoryId = $this->categoryModel->create($name);
            
            echo json_encode([
                'success' => true,
                'category' => [
                    'id' => $categoryId,
                    'name' => $name
                ]
            ]);
            
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    public function update() {
        header('Content-Type: application/json');
        
        try {
            $id = $_POST['id'] ?? null;
            $name = trim($_POST['name'] ?? '');
            
            if (!$id || empty($name)) {
                throw new Exception('Category ID and name are required');
            }
            
            $result = $this->categoryModel->update($id, $name);
            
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
            $id = $_POST['id'] ?? null;
            
            if (!$id) {
                throw new Exception('Category ID is required');
            }
            
            $result = $this->categoryModel->delete($id);
            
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
    
    public function reorder() {
        header('Content-Type: application/json');
        
        try {
            $categoryIds = $_POST['category_ids'] ?? [];
            
            if (empty($categoryIds)) {
                throw new Exception('No categories provided');
            }
            
            $result = $this->categoryModel->reorder($categoryIds);
            
            echo json_encode([
                'success' => true,
                'reordered' => $result
            ]);
            
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    public function getAll() {
        header('Content-Type: application/json');
        
        try {
            $categories = $this->categoryModel->getWithImageCount();
            
            echo json_encode([
                'success' => true,
                'categories' => $categories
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
