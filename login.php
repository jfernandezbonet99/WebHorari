<?php
// login.php - VERSIÓN MEJORADA PARA APPS EXTERNAS
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/db.php';

$error = '';
$response_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $codigo_empresa = trim($_POST['codigo_empresa'] ?? '');
    
    // DEBUG en archivo de log
    $log_message = "Login desde app: $username | Empresa: $codigo_empresa | IP: " . $_SERVER['REMOTE_ADDR'];
    error_log($log_message);
    
    // Configurar sesión para apps externas
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'],
        'secure' => false,  // true si usas HTTPS
        'httponly' => false, // ← IMPORTANTE: false para apps externas
        'samesite' => 'None'
    ]);
    
    session_start();
    
    // Llamar al método de autenticación
    if (Auth::login($username, $password, $codigo_empresa)) {
        // ÉXITO: Preparar respuesta JSON para app Swift
        $session_id = session_id();
        $session_name = session_name(); // Normalmente "PHPSESSID"
        
        // DEBUG
        error_log("Login EXITOSO: $username | Sesión: $session_id | Rol: " . $_SESSION['rol']);
        
        // Establecer cookie manualmente con configuración para apps
        setcookie(
            $session_name,
            $session_id,
            [
                'expires' => 0, // Sesión de navegador
                'path' => '/',
                'domain' => $_SERVER['HTTP_HOST'],
                'secure' => false,
                'httponly' => false, // ← Accesible desde Swift
                'samesite' => 'None'
            ]
        );
        
        // Guardar sesión inmediatamente
        session_write_close();
        
        // Si es una petición de app (identificada por header X-Requested-With)
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) || 
            isset($_SERVER['HTTP_USER_AGENT']) && 
            strpos($_SERVER['HTTP_USER_AGENT'], 'ControlHorari') !== false) {
            
            // Responder con JSON para la app Swift
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Login exitoso',
                'session_id' => $session_id,
                'session_name' => $session_name,
                'user_data' => [
                    'user_id' => $_SESSION['user_id'],
                    'username' => $_SESSION['username'],
                    'rol' => $_SESSION['rol'],
                    'empresa_codigo' => $_SESSION['empresa_codigo'],
                    'nombre' => $_SESSION['nombre']
                ]
            ]);
            exit();
        } else {
            // Para navegador web: redirección normal
            header('Location: dashboard.php');
            exit();
        }
    } else {
        $error = "Credenciales incorrectas";
        error_log("Login FALLIDO: $username");
        
        // Responder con error en JSON para app
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) || 
            isset($_SERVER['HTTP_USER_AGENT']) && 
            strpos($_SERVER['HTTP_USER_AGENT'], 'ControlHorari') !== false) {
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Credenciales incorrectas'
            ]);
            exit();
        }
    }
}

// Si llegamos aquí, es una petición GET (mostrar formulario web normal)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JF Creator - Login</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="login-container">
        <h1>JF Creator</h1>
        <h2>Sistema de Control de Trabajadores Remotos</h2>
        
        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form id="login-form2" method="POST" action="">
            <input class="campo-texto1" type="text" name="username" placeholder="Nombre de usuario" required>
            <input class="campo-texto1" type="password" name="password" placeholder="Contraseña" required>
            <input class="campo-texto1" type="text" name="codigo_empresa" placeholder="Código de empresa" required>
            <button type="submit">Acceder</button>
        </form>
    </div>
</body>
</html>