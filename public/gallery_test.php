<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/mobile_screenshot/assets/css/custom.css" rel="stylesheet">
</head>
<body>
<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../src/models/Image.php';
require_once __DIR__ . '/../src/models/Category.php';

$imageModel = new Image();
$categoryModel = new Category();
$images = $imageModel->getAll();
$categories = $categoryModel->getAll();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 sidebar p-3">
            <h5>Categorías</h5>
            <button class="btn btn-sm btn-primary mb-3" onclick="showNewCategoryModal()">+ Nueva</button>
            
            <div class="list-group">
                <a href="?filter=all" class="list-group-item">Todas (<?= count($images) ?>)</a>
                <?php foreach ($categories as $cat): ?>
                <a href="?category=<?= $cat['id'] ?>" class="list-group-item"><?= htmlspecialchars($cat['name']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="col-md-9 col-lg-10">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <h4>Galería Test</h4>
                <div class="btn-group" id="batchActions" style="display: none;">
                    <button class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                        Acciones (<span id="selectedCount">0</span>)
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="selectAll()">Seleccionar todas</a></li>
                        <li><a class="dropdown-item" href="#" onclick="deselectAll()">Deseleccionar</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" onclick="deleteSelected()">Eliminar</a></li>
                    </ul>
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
                        ?>
                        <img src="<?= $thumbUrl ?>" alt="<?= htmlspecialchars($image['original_name']) ?>">
                        <div class="info">
                            <div class="text-truncate"><?= htmlspecialchars($image['original_name']) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5>Eliminar Imágenes</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Vas a eliminar <strong id="deleteCount">0</strong> imagen(es).</p>
                <input type="password" class="form-control" id="deletePassword" placeholder="Contraseña">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">Eliminar</button>
            </div>
        </div>
    </div>
</div>

<!-- New Category Modal -->
<div class="modal fade" id="newCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Nueva Categoría</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" class="form-control" id="newCategoryName" placeholder="Nombre">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="createCategory()">Crear</button>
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
        if (selectedImages.size > 0) {
            batchActions.style.display = 'block';
            selectedCount.textContent = selectedImages.size;
        } else {
            batchActions.style.display = 'none';
        }
    }
}

function selectAll() {
    document.querySelectorAll('.image-checkbox').forEach(function(cb) {
        cb.checked = true;
        selectedImages.add(cb.value);
    });
    updateBatchActions();
}

function deselectAll() {
    document.querySelectorAll('.image-checkbox').forEach(function(cb) {
        cb.checked = false;
    });
    selectedImages.clear();
    updateBatchActions();
}

function deleteSelected() {
    if (selectedImages.size === 0) return;
    document.getElementById('deleteCount').textContent = selectedImages.size;
    document.getElementById('deletePassword').value = '';
    var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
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

function showNewCategoryModal() {
    var modal = new bootstrap.Modal(document.getElementById('newCategoryModal'));
    modal.show();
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
</script>
</body>
</html>
