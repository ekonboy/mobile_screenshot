<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Mobile Screenshot' ?></title>
    
    <!-- Favicons -->
    <link rel="icon" type="image/png" sizes="16x16" href="/mobile_screenshot/assets/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/mobile_screenshot/assets/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/mobile_screenshot/assets/favicon/apple-icon-180x180.png">
    <link rel="icon" href="/mobile_screenshot/assets/favicon/favicon.ico">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Nioicon (solo iconos) -->
    <link href="/mobile_screenshot/assets/css/nioicon.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="/mobile_screenshot/assets/css/custom.css" rel="stylesheet">
    
    <?php if (AppConfig::isMobile()): ?>
    <style>
        .mobile-upload-container {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-gris) 100%);
        }
        .upload-area {
            border: 3px dashed var(--color-lila);
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .upload-area:hover {
            border-color: var(--color-amarillo);
            background: rgba(208, 255, 113, 0.1);
        }
        .upload-btn {
            background: linear-gradient(45deg, var(--color-lila), #9333ea);
            border: none;
            border-radius: 50px;
            padding: 20px 40px;
            font-size: 1.2rem;
            font-weight: bold;
            color: white;
            transition: transform 0.3s ease;
        }
        .upload-btn:hover {
            transform: scale(1.05);
            background: linear-gradient(45deg, var(--color-amarillo), #a3e635);
            color: var(--color-dark);
        }
        .preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 10px;
            max-height: 200px;
            overflow-y: auto;
        }
        .preview-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            aspect-ratio: 1;
        }
        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .preview-item .remove-btn {
            position: absolute;
            top: 2px;
            right: 2px;
            background: rgba(255,255,255,0.9);
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            cursor: pointer;
        }
    </style>
    <?php endif; ?>
</head>
<body>
    <?php if (AppConfig::isMobile()): ?>
    <!-- Mobile Header -->
    <div class="mobile-upload-container d-flex align-items-center justify-content-center p-4">
        <div class="text-center text-white">
            <div class="mb-4">
                <img src="/mobile_screenshot/assets/logo/logo5.png" alt="Logo" class="logo-img" style="height: 60px;">
            </div>
            <h1 class="mb-4">
                <i class="ni ni-upload-cloud"></i>
                Mobile Screenshot
            </h1>
    <?php else: ?>
    <!-- Desktop Header -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: var(--color-dark);">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2" href="/mobile_screenshot/">
                <img src="/mobile_screenshot/assets/logo/logo5.png" alt="Logo" class="logo-img" style="height: 36px;">
                <span>Mobile Screenshot</span>
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/mobile_screenshot/public/gallery.php">
                    <i class="ni ni-grid"></i> Galería
                </a>
                <a class="nav-link" href="/mobile_screenshot/">
                    <i class="ni ni-upload-cloud"></i> Subir
                </a>
            </div>
        </div>
    </nav>
    <?php endif; ?>
