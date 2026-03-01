<?php
$title = 'Subir Imágenes';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="upload-area p-5 text-center mb-4">
                <i class="bi bi-cloud-upload display-1 text-white mb-3"></i>
                <h2 class="text-white mb-3">Subir Imágenes</h2>
                <p class="text-white-50 mb-4">Arrastra y suelta o selecciona múltiples imágenes</p>
                
                <input type="file" id="fileInput" multiple accept="image/*" style="display: none;">
                <button class="upload-btn" onclick="document.getElementById('fileInput').click()">
                    <i class="bi bi-plus-circle"></i> Seleccionar Imágenes
                </button>
                
                <div class="mt-3">
                    <small class="text-white-50">
                        Formatos: JPG, PNG, WebP | Máximo: 10MB por imagen
                    </small>
                </div>
            </div>
            
            <!-- Preview Area -->
            <div id="previewArea" style="display: none;">
                <h4 class="text-white mb-3">Vista Previa (<span id="fileCount">0</span> archivos)</h4>
                <div class="preview-grid mb-3" id="previewGrid"></div>
                
                <button class="btn btn-success btn-lg w-100" id="uploadBtn" disabled>
                    <i class="bi bi-upload"></i> Subir <span id="uploadCount">0</span> imágenes
                </button>
            </div>
            
            <!-- Progress -->
            <div id="progressArea" style="display: none;">
                <h4 class="text-white mb-3">Subiendo...</h4>
                <div class="progress mb-3">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                         id="progressBar" role="progressbar" style="width: 0%">
                        0%
                    </div>
                </div>
                <div id="uploadLog" class="text-white-50"></div>
            </div>
        </div>
    </div>
</div>

<script>
let selectedFiles = [];

document.getElementById('fileInput').addEventListener('change', function(e) {
    handleFiles(e.target.files);
});

// Drag and drop
const uploadArea = document.querySelector('.upload-area');
uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = 'rgba(255,255,255,0.8)';
});

uploadArea.addEventListener('dragleave', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = 'rgba(255,255,255,0.3)';
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = 'rgba(255,255,255,0.3)';
    handleFiles(e.dataTransfer.files);
});

function handleFiles(files) {
    selectedFiles = Array.from(files).filter(file => {
        if (!file.type.startsWith('image/')) {
            console.warn('Skipping non-image file:', file.name);
            return false;
        }
        if (file.size > 10 * 1024 * 1024) {
            console.warn('File too large:', file.name);
            return false;
        }
        return true;
    });
    
    if (selectedFiles.length > 0) {
        showPreview();
    }
}

function showPreview() {
    const previewArea = document.getElementById('previewArea');
    const previewGrid = document.getElementById('previewGrid');
    const fileCount = document.getElementById('fileCount');
    const uploadBtn = document.getElementById('uploadBtn');
    const uploadCount = document.getElementById('uploadCount');
    
    previewGrid.innerHTML = '';
    fileCount.textContent = selectedFiles.length;
    uploadCount.textContent = selectedFiles.length;
    
    selectedFiles.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewItem = document.createElement('div');
            previewItem.className = 'preview-item';
            previewItem.innerHTML = `
                <img src="${e.target.result}" alt="${file.name}">
                <button class="remove-btn" onclick="removeFile(${index})">×</button>
            `;
            previewGrid.appendChild(previewItem);
        };
        reader.readAsDataURL(file);
    });
    
    previewArea.style.display = 'block';
    uploadBtn.disabled = false;
}

function removeFile(index) {
    selectedFiles.splice(index, 1);
    if (selectedFiles.length > 0) {
        showPreview();
    } else {
        document.getElementById('previewArea').style.display = 'none';
        document.getElementById('fileInput').value = '';
    }
}

document.getElementById('uploadBtn').addEventListener('click', function() {
    uploadFiles();
});

function uploadFiles() {
    const formData = new FormData();
    selectedFiles.forEach(file => {
        formData.append('images[]', file);
    });
    
    const previewArea = document.getElementById('previewArea');
    const progressArea = document.getElementById('progressArea');
    const progressBar = document.getElementById('progressBar');
    const uploadLog = document.getElementById('uploadLog');
    
    previewArea.style.display = 'none';
    progressArea.style.display = 'block';
    
    fetch('/mobile_screenshot/public/api/upload.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            progressBar.style.width = '100%';
            progressBar.textContent = '100%';
            
            let logMessage = `<div class="alert alert-success">
                <i class="bi bi-check-circle"></i> 
                ${data.total_uploaded} imágenes subidas correctamente
            </div>`;
            
            if (data.errors.length > 0) {
                logMessage += `<div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i> 
                    ${data.total_errors} errores
                </div>`;
            }
            
            uploadLog.innerHTML = logMessage;
            
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            throw new Error(data.error);
        }
    })
    .catch(error => {
        uploadLog.innerHTML = `<div class="alert alert-danger">
            <i class="bi bi-x-circle"></i> Error: ${error.message}
        </div>`;
    });
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
