<?php
require_once 'includes/config.php';

// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// Si no está logueado, mostrar login
header('Location: login.php');
exit();
?>