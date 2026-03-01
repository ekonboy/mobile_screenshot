<?php
$title = 'Galería de Imágenes';
require_once __DIR__ . '/../layouts/header.php';
?>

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
                <a href="?filter=all" class="list-group-item list-group-item-action <?= (!isset($_GET['category']) && !isset($_GET['filter'])) ? 'active' : '' ?>">
                    <i class="ni ni-grid"></i> Todas
                    <span class="badge bg-secondary float-end"><?= $stats['total_images'] ?></span>
                </a>
                <a href="?category=uncategorized" class="list-group-item list-group-item-action <?= ($_GET['category'] ?? '') === 'uncategorized' ? 'active' : '' ?>">
                    <i class="ni ni-folder"></i> Sin categoría
                    <span class="badge bg-secondary float-end"><?= count($imageModel->getUncategorized()) ?></span>
                </a>
                <a href="?filter=recent" class="list-group-item list-group-item-action <?= ($_GET['filter'] ?? '') === 'recent' ? 'active' : '' ?>">
                    <i class="ni ni-clock"></i> Recientes
                </a>
            </div>
            
            <div class="list-group">
                <?php foreach ($categories as $category): ?>
                <a href="?category=<?= $category['id'] ?>" 
                   class="list-group-item list-group-item-action category-item <?= ($_GET['category'] ?? '') == $category['id'] ? 'active' : '' ?>"
                   data-category-id="<?= $category['id'] ?>">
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
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <div>
                    <h4 class="mb-0">Galería</h4>
                    <small class="text-muted"><?= count($images) ?> imágenes</small>
                </div>
                
                <div class="d-flex gap-2">
                    <!-- Search -->
                    <div class="input-group" style="width: 300px;">
                        <input type="text" class="form-control" id="searchInput" placeholder="Buscar imágenes...">
                        <button class="btn btn-outline-secondary" onclick="searchImages()">
                            <i class="ni ni-search"></i>
                        </button>
                    </div>
                    
                    <!-- Batch Actions -->
                    <div class="btn-group" id="batchActions" style="display: none;">
                        <button class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                            Acciones (<span id="selectedCount">0</span>)
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" onclick="selectAll()">Seleccionar todas</a></li>
                            <li><a class="dropdown-item" href="#" onclick="deselectAll()">Deseleccionar todas</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" onclick="showCategoryModal()">Asignar categoría</a></li>
                            <li><a class="dropdown-item" href="#" onclick="deleteSelected()">Eliminar</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Image Grid -->
            <div class="p-3">
                <div class="image-grid" id="imageGrid">
                    <?php foreach ($images as $image): ?>
                    <div class="image-card" data-image-id="<?= $image['id'] ?>">
                        <div class="checkbox">
                            <input type="checkbox" class="form-check-input image-checkbox" value="<?= $image['id'] ?>">
                        </div>
                        <?php 
                        // Construir URL correcta para la imagen
                        $year = date('Y', strtotime($image['uploaded_at']));
                        $month = date('m', strtotime($image['uploaded_at']));
                        $thumbUrl = "/mobile_screenshot/storage/thumbs/{$year}/{$month}/" . $image['filename'];
                        $fullUrl = "/mobile_screenshot/storage/uploads/{$year}/{$month}/" . $image['filename'];
                        ?>
                        <img src="<?= $thumbUrl ?>" 
                             alt="<?= htmlspecialchars($image['original_name']) ?>"
                             onclick="viewImage(<?= $image['id'] ?>, '<?= $fullUrl ?>')"
                             onerror="this.src='/mobile_screenshot/assets/images/placeholder.png'">
                        <div class="info">
                            <div class="text-truncate"><?= htmlspecialchars($image['original_name']) ?></div>
                            <small><?= number_format($image['file_size'] / 1024, 1) ?> KB</small>
                            <?php if ($image['category_name']): ?>
                                <div><small><?= htmlspecialchars($image['category_name']) ?></small></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (empty($images)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-images display-1 text-muted"></i>
                    <h4 class="text-muted mt-3">No hay imágenes</h4>
                    <p class="text-muted">Sube algunas imágenes para empezar</p>
                    <a href="/mobile_screenshot/" class="btn btn-primary">
                        <i class="bi bi-cloud-upload"></i> Subir Imágenes
                    </a>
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
                <div class="mb-3">
                    <label class="form-label">Nombre de la categoría</label>
                    <input type="text" class="form-control" id="newCategoryName" placeholder="Ej: Trabajo, Personal, etc.">
                </div>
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
                <div class="mb-3">
                    <label class="form-label">Seleccionar categoría</label>
                    <select class="form-select" id="categorySelect">
                        <option value="">Sin categoría</option>
                        <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="assignCategory()">Asignar</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal (Solo PC) -->
<div class="modal fade desktop-only" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="ni ni-trash"></i> Eliminar Imágenes</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="ni ni-alert-circle"></i> 
                    Vas a eliminar <strong id="deleteCount">0</strong> imagen(es). Esta acción no se puede deshacer.
                </div>
                <div class="mb-3">
                    <label class="form-label">Introduce la contraseña para confirmar:</label>
                    <input type="password" class="form-control" id="deletePassword" placeholder="Contraseña">
                    <div class="invalid-feedback" id="passwordError">Contraseña incorrecta</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                    <i class="ni ni-trash"></i> Eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Variables globales
var selectedImages = new Set();

// Checkbox handling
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
    document.querySelectorAll('.image-checkbox').forEach(function(checkbox) {
        checkbox.checked = true;
        selectedImages.add(checkbox.value);
        var card = document.querySelector('[data-image-id="' + checkbox.value + '"]');
        if (card) card.classList.add('selected');
    });
    updateBatchActions();
}

function deselectAll() {
    document.querySelectorAll('.image-checkbox').forEach(function(checkbox) {
        checkbox.checked = false;
        var card = document.querySelector('[data-image-id="' + checkbox.value + '"]');
        if (card) card.classList.remove('selected');
    });
    selectedImages.clear();
    updateBatchActions();
}

function showNewCategoryModal() {
    var modal = new bootstrap.Modal(document.getElementById('newCategoryModal'));
    modal.show();
}

function createCategory() {
    var name = document.getElementById('newCategoryName').value.trim();
    if (!name) {
        alert('Por favor, introduce un nombre para la categoría');
        return;
    }
    
    fetch('/mobile_screenshot/public/api/categories.php?action=create', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'name=' + encodeURIComponent(name)
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'No se pudo crear la categoría'));
        }
    })
    .catch(function(error) {
        console.error('Error:', error);
        alert('Error de conexión al crear categoría');
    });
}

function showCategoryModal() {
    if (selectedImages.size === 0) {
        alert('Por favor, selecciona al menos una imagen');
        return;
    }
    var modal = new bootstrap.Modal(document.getElementById('assignCategoryModal'));
    modal.show();
}

function assignCategory() {
    var categoryId = document.getElementById('categorySelect').value;
    
    fetch('/mobile_screenshot/public/api/gallery.php?action=update_category', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'image_ids=' + Array.from(selectedImages).join(',') + '&category_id=' + categoryId
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'No se pudo asignar la categoría'));
        }
    })
    .catch(function(error) {
        console.error('Error:', error);
        alert('Error de conexión');
    });
}

function deleteSelected() {
    if (selectedImages.size === 0) {
        alert('Por favor, selecciona al menos una imagen');
        return;
    }
    
    // Mostrar modal con contraseña
    document.getElementById('deleteCount').textContent = selectedImages.size;
    document.getElementById('deletePassword').value = '';
    document.getElementById('deletePassword').classList.remove('is-invalid');
    var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

function confirmDelete() {
    var password = document.getElementById('deletePassword').value;
    var correctPassword = 'PON_AQUI_TU_PASSWORD_DE_BORRADO';
    
    if (password !== correctPassword) {
        document.getElementById('deletePassword').classList.add('is-invalid');
        return;
    }
    
    // Contraseña correcta, proceder con eliminación
    fetch('/mobile_screenshot/public/api/gallery.php?action=delete', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'image_ids=' + Array.from(selectedImages).join(',') + '&password=' + encodeURIComponent(password)
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'No se pudieron eliminar las imágenes'));
        }
    })
    .catch(function(error) {
        console.error('Error:', error);
        alert('Error de conexión');
    });
}

function searchImages() {
    var query = document.getElementById('searchInput').value.trim();
    if (query) {
        window.location.href = '?search=' + encodeURIComponent(query);
    }
}

// Enter en búsqueda
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        searchImages();
    }
});

function viewImage(imageId, fullUrl) {
    window.open(fullUrl, '_blank');
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
