<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Debug JS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h1>Test JavaScript</h1>
    
    <div class="mb-3">
        <input type="text" class="form-control" id="searchInput" placeholder="Buscar...">
        <button class="btn btn-primary mt-2" onclick="testSearch()">Test Buscar</button>
    </div>
    
    <div class="mb-3">
        <input type="checkbox" class="form-check-input image-checkbox" value="1" id="cb1">
        <label for="cb1">Imagen 1</label>
    </div>
    <div class="mb-3">
        <input type="checkbox" class="form-check-input image-checkbox" value="2" id="cb2">
        <label for="cb2">Imagen 2</label>
    </div>
    
    <div id="batchActions" style="display: none;" class="alert alert-info">
        Seleccionadas: <span id="selectedCount">0</span>
    </div>
    
    <div id="output" class="mt-4 p-3 bg-light"></div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    var selectedImages = new Set();
    
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('image-checkbox')) {
            var imageId = e.target.value;
            if (e.target.checked) {
                selectedImages.add(imageId);
            } else {
                selectedImages.delete(imageId);
            }
            updateBatchActions();
            log('Checkbox changed: ' + imageId + ' - Selected: ' + selectedImages.size);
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
    
    function testSearch() {
        var query = document.getElementById('searchInput').value;
        log('Search value: "' + query + '"');
        alert('Valor de búsqueda: ' + query);
    }
    
    function log(msg) {
        document.getElementById('output').innerHTML += '<div>' + msg + '</div>';
        console.log(msg);
    }
    
    log('JavaScript cargado correctamente');
    </script>
</body>
</html>
