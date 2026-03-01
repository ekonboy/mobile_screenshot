<?php
$file = __DIR__ . '/../src/views/desktop/gallery.php';
$content = file_get_contents($file);

echo "<h1>Verificación gallery.php</h1>";
echo "<p><strong>Archivo:</strong> {$file}</p>";
echo "<p><strong>Tamaño:</strong> " . filesize($file) . " bytes</p>";
echo "<p><strong>Última modificación:</strong> " . date('Y-m-d H:i:s', filemtime($file)) . "</p>";

if (strpos($content, 'showNewCategoryModal') !== false) {
    echo "<p style='color:green'>✅ Contiene función showNewCategoryModal</p>";
} else {
    echo "<p style='color:red'>❌ NO contiene función showNewCategoryModal</p>";
}

if (strpos($content, '/mobile_screenshot/public/api/categories.php') !== false) {
    echo "<p style='color:green'>✅ Tiene rutas API correctas</p>";
} else {
    echo "<p style='color:red'>❌ NO tiene rutas API correctas</p>";
}

if (strpos($content, 'thumbUrl') !== false) {
    echo "<p style='color:green'>✅ Tiene código de imágenes actualizado</p>";
} else {
    echo "<p style='color:red'>❌ NO tiene código de imágenes actualizado</p>";
}

echo "<h2>Primeras 50 líneas:</h2>";
echo "<pre>" . htmlspecialchars(implode("\n", array_slice(explode("\n", $content), 0, 50))) . "</pre>";
?>
