<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Diagnóstico Mobile Screenshot</h1>";

// 1. Test DB
echo "<h2>1. Conexión Base de Datos</h2>";
try {
    require_once __DIR__ . '/../config/database.php';
    $db = DatabaseConfig::getInstance()->getConnection();
    echo "<p style='color:green'>✅ Conexión OK</p>";
    
    // Verificar tablas
    $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<p>Tablas: " . implode(', ', $tables) . "</p>";
    
    // Verificar imágenes
    $images = $db->query("SELECT COUNT(*) as total FROM images")->fetch();
    echo "<p>Total imágenes en BD: " . $images['total'] . "</p>";
    
    // Mostrar últimas imágenes
    $lastImages = $db->query("SELECT id, filename, file_path, thumb_path, uploaded_at FROM images ORDER BY id DESC LIMIT 3")->fetchAll();
    if (count($lastImages) > 0) {
        echo "<h3>Últimas imágenes:</h3>";
        foreach ($lastImages as $img) {
            echo "<div style='border:1px solid #ccc; padding:10px; margin:5px;'>";
            echo "<p><strong>ID:</strong> {$img['id']}</p>";
            echo "<p><strong>Filename:</strong> {$img['filename']}</p>";
            echo "<p><strong>File path (BD):</strong> {$img['file_path']}</p>";
            echo "<p><strong>Thumb path (BD):</strong> {$img['thumb_path']}</p>";
            
            // Verificar si existe el archivo
            $fileExists = file_exists($img['file_path']) ? '✅ Existe' : '❌ NO existe';
            echo "<p><strong>Archivo existe:</strong> {$fileExists}</p>";
            
            // Construir URL correcta
            $year = date('Y', strtotime($img['uploaded_at']));
            $month = date('m', strtotime($img['uploaded_at']));
            $thumbUrl = "/mobile_screenshot/storage/thumbs/{$year}/{$month}/" . $img['filename'];
            echo "<p><strong>URL thumb:</strong> {$thumbUrl}</p>";
            echo "<p><strong>Test imagen:</strong> <img src='{$thumbUrl}' style='max-width:100px; max-height:100px;' onerror=\"this.alt='ERROR: No se puede cargar'\"></p>";
            echo "</div>";
        }
    }
    
    // Verificar categorías
    $categories = $db->query("SELECT * FROM categories")->fetchAll();
    echo "<h3>Categorías:</h3>";
    foreach ($categories as $cat) {
        echo "<p>ID: {$cat['id']} - Nombre: {$cat['name']}</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
}

// 2. Verificar carpetas storage
echo "<h2>2. Carpetas Storage</h2>";
$storageDirs = [
    __DIR__ . '/../storage',
    __DIR__ . '/../storage/uploads',
    __DIR__ . '/../storage/thumbs',
    __DIR__ . '/../storage/uploads/2026',
    __DIR__ . '/../storage/uploads/2026/03',
    __DIR__ . '/../storage/thumbs/2026',
    __DIR__ . '/../storage/thumbs/2026/03',
];

foreach ($storageDirs as $dir) {
    $exists = is_dir($dir);
    $writable = $exists ? is_writable($dir) : false;
    $status = $exists ? ($writable ? '✅ OK' : '⚠️ No writable') : '❌ No existe';
    echo "<p>{$dir}: {$status}</p>";
    
    // Listar archivos si existe
    if ($exists && is_readable($dir)) {
        $files = array_diff(scandir($dir), ['.', '..']);
        if (count($files) > 0 && count($files) < 10) {
            echo "<p style='margin-left:20px;'>Archivos: " . implode(', ', $files) . "</p>";
        } elseif (count($files) >= 10) {
            echo "<p style='margin-left:20px;'>Archivos: " . count($files) . " archivos</p>";
        }
    }
}

// 3. Test crear categoría
echo "<h2>3. Test Crear Categoría</h2>";
echo "<form method='POST'>";
echo "<input type='text' name='test_category' placeholder='Nombre categoría'>";
echo "<button type='submit'>Crear</button>";
echo "</form>";

if (isset($_POST['test_category']) && !empty($_POST['test_category'])) {
    try {
        require_once __DIR__ . '/../src/models/Category.php';
        $categoryModel = new Category();
        $id = $categoryModel->create($_POST['test_category']);
        echo "<p style='color:green'>✅ Categoría creada con ID: {$id}</p>";
    } catch (Exception $e) {
        echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
    }
}

echo "<h2>4. Enlaces útiles</h2>";
echo "<p><a href='/mobile_screenshot/public/gallery.php'>Galería</a></p>";
echo "<p><a href='/mobile_screenshot/public/index.php'>Subir (móvil)</a></p>";
echo "<p><a href='/mobile_screenshot/public/api/categories.php?action=get_all'>API Categorías</a></p>";
?>
