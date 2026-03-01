-- Mobile Screenshot Database Schema
-- Compatible con MySQL 5.7+ y MariaDB 10.3+

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_category_name (name)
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
    INDEX idx_uploaded (uploaded_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default category
INSERT IGNORE INTO categories (name, sort_order) VALUES ('Sin categoria', 0);

-- Create indexes
CREATE INDEX idx_images_category_uploaded ON images(category_id, uploaded_at DESC);
CREATE INDEX idx_images_batch_uploaded ON images(upload_batch, uploaded_at DESC);

-- Add foreign key
ALTER TABLE images ADD CONSTRAINT fk_images_category 
FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL;
