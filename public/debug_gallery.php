<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!-- DEBUG: Iniciando carga -->\n";

require_once __DIR__ . '/../src/controllers/GalleryController.php';

echo "<!-- DEBUG: Controlador cargado -->\n";

$controller = new GalleryController();

echo "<!-- DEBUG: Ejecutando index -->\n";

$controller->index();

echo "<!-- DEBUG: Finalizado -->\n";
?>
