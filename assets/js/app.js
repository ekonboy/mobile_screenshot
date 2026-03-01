// Mobile Screenshot JavaScript

// Global variables
let selectedImages = new Set();
let currentCategory = null;
let isUploading = false;

// Utility functions
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Image selection functions
function toggleImageSelection(imageId) {
    const checkbox = document.querySelector(`input[value="${imageId}"]`);
    const card = document.querySelector(`[data-image-id="${imageId}"]`);
    
    if (!checkbox || !card) return;
    
    if (checkbox.checked) {
        selectedImages.add(imageId);
        card.classList.add('selected');
    } else {
        selectedImages.delete(imageId);
        card.classList.remove('selected');
    }
    
    updateBatchActions();
}

function updateBatchActions() {
    const batchActions = document.getElementById('batchActions');
    const selectedCount = document.getElementById('selectedCount');
    
    if (!batchActions || !selectedCount) return;
    
    if (selectedImages.size > 0) {
        batchActions.style.display = 'block';
        selectedCount.textContent = selectedImages.size;
    } else {
        batchActions.style.display = 'none';
    }
}

function selectAll() {
    document.querySelectorAll('.image-checkbox').forEach(checkbox => {
        checkbox.checked = true;
        selectedImages.add(checkbox.value);
        const card = document.querySelector(`[data-image-id="${checkbox.value}"]`);
        if (card) card.classList.add('selected');
    });
    updateBatchActions();
}

function deselectAll() {
    document.querySelectorAll('.image-checkbox').forEach(checkbox => {
        checkbox.checked = false;
        const card = document.querySelector(`[data-image-id="${checkbox.value}"]`);
        if (card) card.classList.remove('selected');
    });
    selectedImages.clear();
    updateBatchActions();
}

// Category functions
function showNewCategoryModal() {
    const modal = new bootstrap.Modal(document.getElementById('newCategoryModal'));
    document.getElementById('newCategoryName').value = '';
    modal.show();
}

function createCategory() {
    const name = document.getElementById('newCategoryName').value.trim();
    if (!name) {
        showNotification('Por favor, introduce un nombre para la categoría', 'warning');
        return;
    }
    
    fetch('/mobile_screenshot/public/api/categories.php?action=create', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'name=' + encodeURIComponent(name)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Categoría creada correctamente', 'success');
            bootstrap.Modal.getInstance(document.getElementById('newCategoryModal')).hide();
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification('Error: ' + data.error, 'danger');
        }
    })
    .catch(error => {
        showNotification('Error de conexión', 'danger');
        console.error('Error:', error);
    });
}

function showCategoryModal() {
    if (selectedImages.size === 0) {
        showNotification('Por favor, selecciona al menos una imagen', 'warning');
        return;
    }
    const modal = new bootstrap.Modal(document.getElementById('assignCategoryModal'));
    modal.show();
}

function assignCategory() {
    const categoryId = document.getElementById('categorySelect').value;
    
    fetch('/mobile_screenshot/public/api/gallery.php?action=update_category', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'image_ids=' + Array.from(selectedImages).join(',') + '&category_id=' + categoryId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Categoría asignada correctamente', 'success');
            bootstrap.Modal.getInstance(document.getElementById('assignCategoryModal')).hide();
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification('Error: ' + data.error, 'danger');
        }
    })
    .catch(error => {
        showNotification('Error de conexión', 'danger');
        console.error('Error:', error);
    });
}

// Image deletion
function deleteSelected() {
    if (selectedImages.size === 0) {
        showNotification('Por favor, selecciona al menos una imagen', 'warning');
        return;
    }
    
    if (!confirm(`¿Estás seguro de eliminar ${selectedImages.size} imagen(es)? Esta acción no se puede deshacer.`)) {
        return;
    }
    
    fetch('/mobile_screenshot/public/api/gallery.php?action=delete', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'image_ids=' + Array.from(selectedImages).join(',')
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(`${data.deleted} imagen(es) eliminadas correctamente`, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification('Error: ' + data.error, 'danger');
        }
    })
    .catch(error => {
        showNotification('Error de conexión', 'danger');
        console.error('Error:', error);
    });
}

// Search functionality
function searchImages() {
    const query = document.getElementById('searchInput').value.trim();
    if (query) {
        window.location.href = '?search=' + encodeURIComponent(query);
    } else {
        window.location.href = '?';
    }
}

// Image viewer (placeholder)
function viewImage(imageId) {
    // TODO: Implement modal image viewer
    console.log('View image:', imageId);
    showNotification('Visor de imágenes próximamente', 'info');
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + A to select all
    if ((e.ctrlKey || e.metaKey) && e.key === 'a') {
        e.preventDefault();
        selectAll();
    }
    
    // Escape to deselect all
    if (e.key === 'Escape') {
        deselectAll();
    }
    
    // Ctrl/Cmd + F to focus search
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.focus();
        }
    }
    
    // Delete key to delete selected
    if (e.key === 'Delete' && selectedImages.size > 0) {
        deleteSelected();
    }
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Checkbox handling for image selection
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('image-checkbox')) {
            const imageId = e.target.value;
            const card = document.querySelector(`[data-image-id="${imageId}"]`);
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
    
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Search input enter key
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchImages();
            }
        });
    }
    
    // Auto-hide notifications
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-close')) {
            const alert = e.target.closest('.alert');
            if (alert) {
                alert.remove();
            }
        }
    });
    
    // Drag and drop for upload area
    const uploadArea = document.querySelector('.upload-area');
    if (uploadArea) {
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            // Handle dropped files
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                // This would be handled by the upload controller
                console.log('Files dropped:', files);
            }
        });
    }
});

// Export functions for global access
window.MobileScreenshot = {
    toggleImageSelection,
    selectAll,
    deselectAll,
    showNewCategoryModal,
    createCategory,
    showCategoryModal,
    assignCategory,
    deleteSelected,
    searchImages,
    viewImage,
    showNotification
};
