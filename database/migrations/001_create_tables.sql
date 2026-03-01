-- Mobile Screenshot Database Schema
-- Created: 2026-02-28
-- Engine: MySQL 8.0+ / MariaDB 10.3+
-- Charset: utf8mb4_unicode_ci

-- Create database if not exists (uncomment for initial setup)
-- CREATE DATABASE IF NOT EXISTS mobilescreenshot CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE mobilescreenshot;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY uk_category_name (name),
    INDEX idx_sort_order (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Images table
CREATE TABLE IF NOT EXISTS images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    original_name VARCHAR(255) NOT NULL,
    filename VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    thumb_path VARCHAR(500) NOT NULL,
    file_size INT NOT NULL,
    mime_type VARCHAR(50) NOT NULL,
    width INT NOT NULL,
    height INT NOT NULL,
    category_id INT NULL,
    upload_batch VARCHAR(50) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY uk_image_filename (filename),
    INDEX idx_category (category_id),
    INDEX idx_batch (upload_batch),
    INDEX idx_uploaded (uploaded_at),
    INDEX idx_original_name (original_name),
    
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default category
INSERT IGNORE INTO categories (name, sort_order) VALUES ('Sin categoría', 0);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_images_category_uploaded ON images(category_id, uploaded_at DESC);
CREATE INDEX IF NOT EXISTS idx_images_batch_uploaded ON images(upload_batch, uploaded_at DESC);

-- Add full-text search index for image names (MySQL 5.6+)
-- ALTER TABLE images ADD FULLTEXT(original_name, filename);

-- Sample data for testing (optional)
/*
INSERT INTO categories (name, sort_order) VALUES 
    ('Trabajo', 1),
    ('Personal', 2),
    ('Proyectos', 3),
    ('Referencias', 4);

-- Sample images (for testing)
INSERT INTO images (
    original_name, filename, file_path, thumb_path, 
    file_size, mime_type, width, height, category_id, upload_batch
) VALUES 
    ('screenshot1.png', '28_02_2026_screenshot1-a1b2c3.webp', 
     '/storage/uploads/2026/02/28_02_2026_screenshot1-a1b2c3.webp',
     '/storage/thumbs/2026/02/28_02_2026_screenshot1-a1b2c3.webp',
     102400, 'image/webp', 1920, 1080, 1, '20260228120000'),
     
    ('photo2.jpg', '28_02_2026_photo2-d4e5f6.webp',
     '/storage/uploads/2026/02/28_02_2026_photo2-d4e5f6.webp',
     '/storage/thumbs/2026/02/28_02_2026_photo2-d4e5f6.webp',
     204800, 'image/webp', 1280, 720, NULL, '20260228120001');
*/

-- Views for common queries
CREATE OR REPLACE VIEW v_image_stats AS
SELECT 
    c.id as category_id,
    c.name as category_name,
    COUNT(i.id) as image_count,
    COALESCE(SUM(i.file_size), 0) as total_size,
    MAX(i.uploaded_at) as last_upload
FROM categories c
LEFT JOIN images i ON c.id = i.category_id
GROUP BY c.id, c.name;

CREATE OR REPLACE VIEW v_recent_uploads AS
SELECT 
    i.*,
    c.name as category_name
FROM images i
LEFT JOIN categories c ON i.category_id = c.id
WHERE i.uploaded_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
ORDER BY i.uploaded_at DESC;

-- Stored procedures for common operations
DELIMITER //

CREATE PROCEDURE IF NOT EXISTS GetCategoryStats()
BEGIN
    SELECT 
        c.id,
        c.name,
        COUNT(i.id) as image_count,
        COALESCE(SUM(i.file_size), 0) as total_size,
        ROUND(COALESCE(SUM(i.file_size), 0) / 1024 / 1024, 2) as total_size_mb
    FROM categories c
    LEFT JOIN images i ON c.id = i.category_id
    GROUP BY c.id, c.name
    ORDER BY c.sort_order ASC, c.name ASC;
END//

CREATE PROCEDURE IF NOT EXISTS GetUncategorizedImages()
BEGIN
    SELECT 
        i.*,
        'Sin categoría' as category_name
    FROM images i
    WHERE i.category_id IS NULL
    ORDER BY i.uploaded_at DESC;
END//

DELIMITER ;

-- Triggers for maintaining data integrity
DELIMITER //

CREATE TRIGGER IF NOT EXISTS before_category_delete 
BEFORE DELETE ON categories
FOR EACH ROW
BEGIN
    UPDATE images SET category_id = NULL WHERE category_id = OLD.id;
END//

DELIMITER ;

-- Final setup verification
SELECT 'Database schema created successfully' as status;
