<?php
header('Content-Type: text/html; charset=utf-8');

// Verificar archivos
$files = [
    'gallery.php' => __DIR__ . '/../src/views/desktop/gallery.php',
    'header.php' => __DIR__ . '/../src/views/layouts/header.php',
    'footer.php' => __DIR__ . '/../src/views/layouts/footer.php',
    'custom.css' => __DIR__ . '/../assets/css/custom.css',
    'nioicon.css' => __DIR__ . '/../assets/css/nioicon.css',
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Debug Completo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h1>Diagnóstico Completo</h1>
    
    <h2>1. Archivos en servidor</h2>
    <table class="table table-bordered">
        <tr><th>Archivo</th><th>Existe</th><th>Tamaño</th><th>Modificado</th></tr>
        <?php foreach ($files as $name => $path): ?>
        <tr>
            <td><?= $name ?></td>
            <td><?= file_exists($path) ? '✅ Sí' : '❌ No' ?></td>
            <td><?= file_exists($path) ? filesize($path) . ' bytes' : '-' ?></td>
            <td><?= file_exists($path) ? date('Y-m-d H:i:s', filemtime($path)) : '-' ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <h2>2. Contenido de gallery.php (últimas 50 líneas del script)</h2>
    <?php
    $galleryContent = file_get_contents($files['gallery.php']);
    
    // Buscar el tag <script>
    if (preg_match('/<script>(.*?)<\/script>/s', $galleryContent, $matches)) {
        echo '<pre style="background:#f5f5f5; padding:10px; max-height:400px; overflow:auto;">';
        echo htmlspecialchars(substr($matches[1], 0, 2000));
        echo '</pre>';
    } else {
        echo '<p class="text-danger">No se encontró tag script en gallery.php</p>';
    }
    ?>
    
    <h2>3. ¿header.php carga nioicon.css?</h2>
    <?php
    $headerContent = file_get_contents($files['header.php']);
    if (strpos($headerContent, 'nioicon.css') !== false) {
        echo '<p class="text-success">✅ Sí, carga nioicon.css</p>';
    } else {
        echo '<p class="text-danger">❌ No carga nioicon.css</p>';
    }
    if (strpos($headerContent, 'app.css') !== false) {
        echo '<p class="text-warning">⚠️ Todavía carga app.css (puede causar problemas)</p>';
    }
    ?>
    
    <h2>4. ¿footer.php carga app.js?</h2>
    <?php
    $footerContent = file_get_contents($files['footer.php']);
    if (strpos($footerContent, 'app.js') !== false) {
        echo '<p class="text-warning">⚠️ Sí, carga app.js (puede causar conflictos)</p>';
    } else {
        echo '<p class="text-success">✅ No carga app.js</p>';
    }
    ?>
    
    <h2>5. Test de JavaScript inline</h2>
    <div class="mb-3">
        <button class="btn btn-primary" onclick="alert('Clic funciona!')">Test Clic</button>
        <input type="checkbox" id="testCb" onchange="document.getElementById('testResult').textContent = this.checked ? 'Marcado' : 'Desmarcado'">
        <label for="testCb">Test Checkbox</label>
        <span id="testResult" class="ms-2 badge bg-info">-</span>
    </div>
    
    <h2>6. Ver código fuente de gallery.php</h2>
    <p><a href="view-source:<?= 'https://' . $_SERVER['HTTP_HOST'] . '/mobile_screenshot/public/gallery.php' ?>" target="_blank">Ver código fuente</a> (clic derecho → Ver código fuente de la página)</p>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
