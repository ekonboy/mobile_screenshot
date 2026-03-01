<?php
require_once __DIR__ . '/../core/Database.php';

class Image {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function create($data) {
        return $this->db->insert('images', $data);
    }
    
    public function getById($id) {
        $sql = "
            SELECT i.*, c.name as category_name 
            FROM images i 
            LEFT JOIN categories c ON i.category_id = c.id 
            WHERE i.id = ?
        ";
        return $this->db->fetch($sql, [$id]);
    }
    
    public function getAll($limit = null, $offset = 0) {
        $sql = "
            SELECT i.*, c.name as category_name 
            FROM images i 
            LEFT JOIN categories c ON i.category_id = c.id 
            ORDER BY i.uploaded_at DESC
        ";
        
        $params = [];
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $params = [$limit, $offset];
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getByCategory($categoryId, $limit = null, $offset = 0) {
        $sql = "
            SELECT i.*, c.name as category_name 
            FROM images i 
            LEFT JOIN categories c ON i.category_id = c.id 
            WHERE i.category_id = ? 
            ORDER BY i.uploaded_at DESC
        ";
        
        $params = [$categoryId];
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getUncategorized($limit = null, $offset = 0) {
        $sql = "
            SELECT i.*, c.name as category_name 
            FROM images i 
            LEFT JOIN categories c ON i.category_id = c.id 
            WHERE i.category_id IS NULL 
            ORDER BY i.uploaded_at DESC
        ";
        
        $params = [];
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $params = [$limit, $offset];
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getByBatch($batchId) {
        $sql = "
            SELECT i.*, c.name as category_name 
            FROM images i 
            LEFT JOIN categories c ON i.category_id = c.id 
            WHERE i.upload_batch = ? 
            ORDER BY i.uploaded_at DESC
        ";
        return $this->db->fetchAll($sql, [$batchId]);
    }
    
    public function search($term, $limit = null, $offset = 0) {
        $sql = "
            SELECT i.*, c.name as category_name 
            FROM images i 
            LEFT JOIN categories c ON i.category_id = c.id 
            WHERE i.original_name LIKE ? OR i.filename LIKE ? 
            ORDER BY i.uploaded_at DESC
        ";
        
        $searchTerm = "%{$term}%";
        $params = [$searchTerm, $searchTerm];
        
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function updateCategory($imageIds, $categoryId) {
        if (!is_array($imageIds)) {
            $imageIds = [$imageIds];
        }
        
        $placeholders = implode(',', array_fill(0, count($imageIds), '?'));
        $sql = "id IN ({$placeholders})";
        
        return $this->db->update('images', ['category_id' => $categoryId], $sql, $imageIds);
    }
    
    public function delete($imageIds) {
        if (!is_array($imageIds)) {
            $imageIds = [$imageIds];
        }
        
        $placeholders = implode(',', array_fill(0, count($imageIds), '?'));
        $sql = "id IN ({$placeholders})";
        
        return $this->db->delete('images', $sql, $imageIds);
    }
    
    public function getStats() {
        $sql = "
            SELECT 
                COUNT(*) as total_images,
                COALESCE(SUM(file_size), 0) as total_size,
                COUNT(DISTINCT upload_batch) as total_batches
            FROM images
        ";
        return $this->db->fetch($sql);
    }
    
    public function getStatsByCategory() {
        $sql = "
            SELECT 
                c.id,
                c.name,
                COUNT(i.id) as image_count,
                COALESCE(SUM(i.file_size), 0) as total_size
            FROM categories c
            LEFT JOIN images i ON c.id = i.category_id
            GROUP BY c.id, c.name
            ORDER BY c.sort_order ASC, c.name ASC
        ";
        return $this->db->fetchAll($sql);
    }
    
    public function getRecent($days = 7, $limit = 10) {
        $sql = "
            SELECT i.*, c.name as category_name 
            FROM images i 
            LEFT JOIN categories c ON i.category_id = c.id 
            WHERE i.uploaded_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
            ORDER BY i.uploaded_at DESC
            LIMIT ?
        ";
        return $this->db->fetchAll($sql, [$days, $limit]);
    }
}
