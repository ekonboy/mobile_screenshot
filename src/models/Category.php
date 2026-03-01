<?php
require_once __DIR__ . '/../core/Database.php';

class Category {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function getAll() {
        $sql = "SELECT * FROM categories ORDER BY sort_order ASC, name ASC";
        return $this->db->fetchAll($sql);
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM categories WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    public function create($name, $sortOrder = 0) {
        $data = [
            'name' => $name,
            'sort_order' => $sortOrder
        ];
        
        try {
            return $this->db->insert('categories', $data);
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                throw new Exception("Category name already exists.");
            }
            throw $e;
        }
    }
    
    public function update($id, $name, $sortOrder = null) {
        $data = ['name' => $name];
        $sql = "id = ?";
        $params = [$id];
        
        if ($sortOrder !== null) {
            $data['sort_order'] = $sortOrder;
        }
        
        return $this->db->update('categories', $data, $sql, $params);
    }
    
    public function delete($id) {
        $sql = "id = ?";
        return $this->db->delete('categories', $sql, [$id]);
    }
    
    public function getWithImageCount() {
        $sql = "
            SELECT 
                c.*,
                COUNT(i.id) as image_count,
                COALESCE(SUM(i.file_size), 0) as total_size
            FROM categories c
            LEFT JOIN images i ON c.id = i.category_id
            GROUP BY c.id
            ORDER BY c.sort_order ASC, c.name ASC
        ";
        return $this->db->fetchAll($sql);
    }
    
    public function reorder($categoryIds) {
        $this->db->query("UPDATE categories SET sort_order = 0");
        
        foreach ($categoryIds as $index => $categoryId) {
            $sql = "id = ?";
            $this->db->update('categories', ['sort_order' => $index + 1], $sql, [$categoryId]);
        }
        
        return true;
    }
}
