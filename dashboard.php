<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

Auth::checkAuth();

$rol = $_SESSION['rol'];
$nombre = $_SESSION['nombre'];
$empresa = $_SESSION['empresa_codigo'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - JF Creator</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <header class="dashboard-header">
            <div class="user-info">
                <h1><i class="fas fa-tachometer-alt"></i> Panel de Control</h1>
                <div class="user-details">
                    <span class="badge-user"><i class="fas fa-user"></i> <?php echo htmlspecialchars($nombre); ?></span>
                    <span class="badge-rol"><i class="fas fa-user-tag"></i> <?php echo ucfirst($rol); ?></span>
                    <span class="badge-empresa"><i class="fas fa-building"></i> <?php echo htmlspecialchars($empresa); ?></span>
                </div>
            </div>
            <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </header>
        
        <!-- Contenido según rol -->
        <main class="dashboard-content">
            <?php
            // Incluir el template correspondiente al rol
            $template_file = 'templates/' . $rol . '.php';
            
            if (file_exists($template_file)) {
                include $template_file;
            } else {
                echo '<div class="error-card">';
                echo '<h2><i class="fas fa-exclamation-triangle"></i> Error</h2>';
                echo '<p>No se encontró el template para el rol: ' . $rol . '</p>';
                echo '<p>Archivo buscado: ' . $template_file . '</p>';
                echo '</div>';
            }
            ?>
        </main>
        
        <!-- Footer -->
        <footer class="dashboard-footer">
            <p>JF Creator - Sistema de Control de Trabajadores Remotos</p>
            <p class="version">v1.0 | © <?php echo date('Y'); ?></p>
        </footer>
    </div>
    
    <!-- Scripts principales -->
    <script src="js/main.js"></script>
    
    <!-- Scripts específicos por rol -->
    <?php if (file_exists('js/' . $rol . '.js')): ?>
    <script src="js/<?php echo $rol; ?>.js"></script>
    <?php endif; ?>
</body>
</html>