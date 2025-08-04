<?php
/**
 * Archivo de configuración para la base de datos
 * Contiene las credenciales y configuraciones necesarias
 */

// Configuración de la base de datos
define('DB_HOST', 'localhost:8889');  // ¡Importante el puerto 8889!
define('DB_NAME', 'farmacia_db');
define('DB_USER', 'root');
define('DB_PASS', 'root');            // Contraseña es 'root' en MAMP
define('DB_CHARSET', 'utf8mb4');

// Configuración de sesiones
define('SESSION_NAME', 'farmacia_admin');
define('SESSION_LIFETIME', 3600); // 1 hora en segundos

// Configuración de seguridad
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123'); // En producción, usar hash

// Configuración de la aplicación
define('APP_NAME', 'Catálogo Farmacia');
define('APP_VERSION', '1.0.0');

// Configuración de timezone
date_default_timezone_set('America/Mexico_City');

// Configuración de errores (cambiar en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Headers de seguridad
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
?>