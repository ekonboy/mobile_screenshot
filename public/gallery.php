<?php
// Versión simplificada que funciona
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../src/models/Image.php';
require_once __DIR__ . '/../src/models/Category.php';

$imageModel = new Image();
$categoryModel = new Category();

// Filtros
$categoryId = $_GET['category'] ?? null;
$filter = $_GET['filter'] ?? null;
$search = $_GET['search'] ?? null;

if ($search) {
    $images = $imageModel->search($search);
} elseif ($categoryId === 'uncategorized') {
    $images = $imageModel->getUncategorized();
} elseif ($categoryId && is_numeric($categoryId)) {
    $images = $imageModel->getByCategory($categoryId);
} elseif ($filter === 'recent') {
    $images = $imageModel->getRecent(7, 50);
} else {
    $images = $imageModel->getAll();
}

$categories = $categoryModel->getAll();
$stats = $imageModel->getStats();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería de Imágenes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/mobile_screenshot/assets/css/nioicon.css" rel="stylesheet">
    <link href="/mobile_screenshot/assets/css/custom.css" rel="stylesheet">
</head>
<body>
<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background: var(--color-dark);">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="/mobile_screenshot/">
            <img src="/mobile_screenshot/assets/logo/logo5.png" alt="Logo" style="height: 36px;">
            <span>Mobile Screenshot</span>
        </a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link active" href="/mobile_screenshot/public/gallery.php">
                <i class="ni ni-grid"></i> Galería
            </a>
            <a class="nav-link" href="/mobile_screenshot/">
                <i class="ni ni-upload-cloud"></i> Subir
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Categorías</h5>
                <button class="btn btn-sm btn-primary" onclick="showNewCategoryModal()">
                    <i class="ni ni-plus"></i>
                </button>
            </div>
            
            <div class="list-group mb-3">
                <a href="?filter=all" class="list-group-item list-group-item-action <?= (!$categoryId && !$filter) ? 'active' : '' ?>">
                    <i class="ni ni-grid"></i> Todas
                    <span class="badge bg-secondary float-end"><?= $stats['total_images'] ?></span>
                </a>
                <a href="?category=uncategorized" class="list-group-item list-group-item-action <?= $categoryId === 'uncategorized' ? 'active' : '' ?>">
                    <i class="ni ni-folder"></i> Sin categoría
                    <span class="badge bg-secondary float-end"><?= count($imageModel->getUncategorized()) ?></span>
                </a>
                <a href="?filter=recent" class="list-group-item list-group-item-action <?= $filter === 'recent' ? 'active' : '' ?>">
                    <i class="ni ni-clock"></i> Recientes
                </a>
            </div>
            
            <div class="list-group">
                <?php foreach ($categories as $category): ?>
                <a href="?category=<?= $category['id'] ?>" 
                   class="list-group-item list-group-item-action <?= $categoryId == $category['id'] ? 'active' : '' ?>">
                    <i class="ni ni-folder-fill"></i> <?= htmlspecialchars($category['name']) ?>
                    <span class="badge bg-secondary float-end"><?= $category['image_count'] ?></span>
                </a>
                <?php endforeach; ?>
            </div>
            
            <!-- Stats -->
            <div class="mt-4">
                <div class="stats-card p-3">
                    <h6 class="mb-2">Estadísticas</h6>
                    <div class="small">
                        <div>Total: <?= $stats['total_images'] ?> imágenes</div>
                        <div>Tamaño: <?= number_format($stats['total_size'] / 1024 / 1024, 2) ?> MB</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <div>
                    <h4 class="mb-0">Galería</h4>
                    <small class="text-muted"><?= count($images) ?> imágenes</small>
                </div>
                
                <div class="d-flex gap-2">
                    <div class="input-group" style="width: 300px;">
                        <input type="text" class="form-control" id="searchInput" placeholder="Buscar..." autocomplete="off">
                        <button class="btn btn-outline-secondary" onclick="searchImages()">
                            <i class="ni ni-search"></i>
                        </button>
                    </div>
                    
                    <div class="btn-group" id="batchActions" style="display: none;">
                        <button class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                            Acciones (<span id="selectedCount">0</span>)
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" onclick="selectAll()">Seleccionar todas</a></li>
                            <li><a class="dropdown-item" href="#" onclick="deselectAll()">Deseleccionar</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" onclick="showCategoryModal()">Asignar categoría</a></li>
                            <li><a class="dropdown-item text-danger" href="#" onclick="deleteSelected()">Eliminar</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="p-3">
                <div class="image-grid">
                    <?php foreach ($images as $image): ?>
                    <div class="image-card" data-image-id="<?= $image['id'] ?>">
                        <div class="checkbox">
                            <input type="checkbox" class="form-check-input image-checkbox" value="<?= $image['id'] ?>">
                        </div>
                        <?php 
                        $year = date('Y', strtotime($image['uploaded_at']));
                        $month = date('m', strtotime($image['uploaded_at']));
                        $thumbUrl = "/mobile_screenshot/storage/thumbs/{$year}/{$month}/" . $image['filename'];
                        $fullUrl = "/mobile_screenshot/storage/uploads/{$year}/{$month}/" . $image['filename'];
                        ?>
                        <img src="<?= $thumbUrl ?>" 
                             alt="<?= htmlspecialchars($image['original_name']) ?>"
                             onclick="openViewer(<?= $image['id'] ?>)">
                        <div class="info">
                            <div class="text-truncate"><?= htmlspecialchars($image['original_name']) ?></div>
                            <small><?= number_format($image['file_size'] / 1024, 1) ?> KB</small>
                            <?php if (!empty($image['category_name'])): ?>
                            <div><small class="text-muted"><?= htmlspecialchars($image['category_name']) ?></small></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (empty($images)): ?>
                <div class="text-center py-5">
                    <h4 class="text-muted">No hay imágenes</h4>
                    <a href="/mobile_screenshot/" class="btn btn-primary">Subir Imágenes</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- New Category Modal -->
<div class="modal fade" id="newCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nueva Categoría</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" class="form-control" id="newCategoryName" placeholder="Nombre de la categoría">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="createCategory()">Crear</button>
            </div>
        </div>
    </div>
</div>

<!-- Assign Category Modal -->
<div class="modal fade" id="assignCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asignar Categoría</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <select class="form-select" id="categorySelect">
                    <option value="">Sin categoría</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="assignCategory()">Asignar</button>
            </div>
        </div>
    </div>
</div>

<!-- Image Viewer Modal (Lightbox) -->
<div class="modal fade" id="imageViewerModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content" style="background: rgba(0,0,0,0.95);">
            <div class="modal-header border-0">
                <span class="text-white" id="imageViewerTitle">Imagen</span>
                <span class="text-muted ms-2" id="imageViewerCounter">1 / 10</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body d-flex align-items-center justify-content-center p-0 position-relative">
                <!-- Botón Anterior -->
                <button class="btn btn-dark position-absolute start-0 ms-3" onclick="prevImage()" id="prevBtn" style="z-index:10; font-size: 2rem; opacity: 0.7;">
                    ‹
                </button>
                
                <!-- Imagen -->
                <img src="" id="viewerImage" style="max-width: 90%; max-height: 85vh; object-fit: contain;">
                
                <!-- Botón Siguiente -->
                <button class="btn btn-dark position-absolute end-0 me-3" onclick="nextImage()" id="nextBtn" style="z-index:10; font-size: 2rem; opacity: 0.7;">
                    ›
                </button>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <a href="#" id="downloadLink" class="btn btn-outline-light" download>
                    <i class="ni ni-download"></i> Descargar
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="ni ni-trash"></i> Eliminar Imágenes</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    Vas a eliminar <strong id="deleteCount">0</strong> imagen(es). Esta acción no se puede deshacer.
                </div>
                <input type="password" class="form-control" id="deletePassword" placeholder="Contraseña">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">Eliminar</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
var selectedImages = new Set();

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('image-checkbox')) {
        var imageId = e.target.value;
        var card = document.querySelector('[data-image-id="' + imageId + '"]');
        if (e.target.checked) {
            selectedImages.add(imageId);
            if (card) card.classList.add('selected');
        } else {
            selectedImages.delete(imageId);
            if (card) card.classList.remove('selected');
        }
        updateBatchActions();
    }
});

function updateBatchActions() {
    var batchActions = document.getElementById('batchActions');
    var selectedCount = document.getElementById('selectedCount');
    if (batchActions && selectedCount) {
        batchActions.style.display = selectedImages.size > 0 ? 'block' : 'none';
        selectedCount.textContent = selectedImages.size;
    }
}

function selectAll() {
    document.querySelectorAll('.image-checkbox').forEach(function(cb) {
        cb.checked = true;
        selectedImages.add(cb.value);
        var card = document.querySelector('[data-image-id="' + cb.value + '"]');
        if (card) card.classList.add('selected');
    });
    updateBatchActions();
}

function deselectAll() {
    document.querySelectorAll('.image-checkbox').forEach(function(cb) {
        cb.checked = false;
        var card = document.querySelector('[data-image-id="' + cb.value + '"]');
        if (card) card.classList.remove('selected');
    });
    selectedImages.clear();
    updateBatchActions();
}

function showNewCategoryModal() {
    document.getElementById('newCategoryName').value = '';
    new bootstrap.Modal(document.getElementById('newCategoryModal')).show();
}

function createCategory() {
    var name = document.getElementById('newCategoryName').value.trim();
    if (!name) return alert('Introduce un nombre');
    
    fetch('/mobile_screenshot/public/api/categories.php?action=create', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'name=' + encodeURIComponent(name)
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) location.reload();
        else alert('Error: ' + data.error);
    });
}

function showCategoryModal() {
    if (selectedImages.size === 0) return alert('Selecciona al menos una imagen');
    new bootstrap.Modal(document.getElementById('assignCategoryModal')).show();
}

function assignCategory() {
    var categoryId = document.getElementById('categorySelect').value;
    
    fetch('/mobile_screenshot/public/api/gallery.php?action=update_category', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'image_ids=' + Array.from(selectedImages).join(',') + '&category_id=' + categoryId
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) location.reload();
        else alert('Error: ' + data.error);
    });
}

function deleteSelected() {
    if (selectedImages.size === 0) return alert('Selecciona al menos una imagen');
    document.getElementById('deleteCount').textContent = selectedImages.size;
    document.getElementById('deletePassword').value = '';
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function confirmDelete() {
    var password = document.getElementById('deletePassword').value;
    if (password !== 'PON_AQUI_TU_PASSWORD_DE_BORRADO') {
        alert('Contraseña incorrecta');
        return;
    }
    
    fetch('/mobile_screenshot/public/api/gallery.php?action=delete', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'image_ids=' + Array.from(selectedImages).join(',') + '&password=' + password
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) location.reload();
        else alert('Error: ' + data.error);
    });
}

function searchImages() {
    var query = document.getElementById('searchInput').value.trim();
    if (query) window.location.href = '?search=' + encodeURIComponent(query);
}

document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') searchImages();
});

// ===== IMAGE VIEWER (LIGHTBOX) =====
var imageList = [];
var currentImageIndex = 0;

// Construir lista de imágenes al cargar
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.image-card').forEach(function(card) {
        var img = card.querySelector('img');
        var id = card.getAttribute('data-image-id');
        var thumbSrc = img.getAttribute('src');
        // Convertir thumb a full: /storage/thumbs/ -> /storage/uploads/
        var fullSrc = thumbSrc.replace('/storage/thumbs/', '/storage/uploads/');
        var title = img.getAttribute('alt') || 'Imagen';
        imageList.push({ id: id, src: fullSrc, title: title });
    });
});

function openViewer(imageId) {
    // Encontrar índice de la imagen
    for (var i = 0; i < imageList.length; i++) {
        if (imageList[i].id == imageId) {
            currentImageIndex = i;
            break;
        }
    }
    showCurrentImage();
    new bootstrap.Modal(document.getElementById('imageViewerModal')).show();
}

function showCurrentImage() {
    var img = imageList[currentImageIndex];
    document.getElementById('viewerImage').src = img.src;
    document.getElementById('imageViewerTitle').textContent = img.title;
    document.getElementById('imageViewerCounter').textContent = (currentImageIndex + 1) + ' / ' + imageList.length;
    document.getElementById('downloadLink').href = img.src;
    
    // Mostrar/ocultar botones según posición
    document.getElementById('prevBtn').style.visibility = currentImageIndex > 0 ? 'visible' : 'hidden';
    document.getElementById('nextBtn').style.visibility = currentImageIndex < imageList.length - 1 ? 'visible' : 'hidden';
}

function prevImage() {
    if (currentImageIndex > 0) {
        currentImageIndex--;
        showCurrentImage();
    }
}

function nextImage() {
    if (currentImageIndex < imageList.length - 1) {
        currentImageIndex++;
        showCurrentImage();
    }
}

// Navegación con teclado
document.addEventListener('keydown', function(e) {
    var modal = document.getElementById('imageViewerModal');
    if (modal.classList.contains('show')) {
        if (e.key === 'ArrowLeft') prevImage();
        if (e.key === 'ArrowRight') nextImage();
        if (e.key === 'Escape') bootstrap.Modal.getInstance(modal).hide();
    }
});
</script>
</body>
</html>
