<?php
/**
 * Sistema de autenticación para el panel de administración
 */

session_start();
require_once 'config.php';
require_once 'conexion.php';

class Auth {
    private $db;

    public function __construct() {
        $this->db = Conexion::getInstance();
    }

    /**
     * Autentica un usuario
     */
    public function login($username, $password) {
        // Opción 1: Autenticación hardcodeada (más simple)
        if ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_username'] = $username;
            $_SESSION['login_time'] = time();
            return true;
        }

        // Opción 2: Autenticación con base de datos (comentada, pero disponible)
        /*
        $query = "SELECT id, username, password, rol FROM usuarios WHERE username = ? AND rol = 'admin'";
        $result = $this->db->select($query, [$username]);
        
        if ($result && count($result) > 0) {
            $user = $result[0];
            if (password_verify($password, $user['password'])) {
                $_SESSION['admin_logged'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['login_time'] = time();
                return true;
            }
        }
        */

        return false;
    }

    /**
     * Cierra la sesión
     */
    public function logout() {
        session_unset();
        session_destroy();
        return true;
    }

    /**
     * Verifica si el usuario está autenticado
     */
    public function isLoggedIn() {
        if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
            return false;
        }

        // Verificar tiempo de sesión
        if (isset($_SESSION['login_time'])) {
            if (time() - $_SESSION['login_time'] > SESSION_LIFETIME) {
                $this->logout();
                return false;
            }
        }

        return true;
    }

    /**
     * Requiere autenticación para continuar
     */
    public function requireAuth() {
        if (!$this->isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            exit;
        }
    }

    /**
     * Obtiene el usuario actual
     */
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return $_SESSION['admin_username'];
        }
        return null;
    }
}

// Manejo de peticiones AJAX para login/logout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $auth = new Auth();
    header('Content-Type: application/json');

    switch ($_POST['action']) {
        case 'login':
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                echo json_encode(['success' => false, 'message' => 'Usuario y contraseña requeridos']);
                exit;
            }

            if ($auth->login($username, $password)) {
                echo json_encode(['success' => true, 'message' => 'Login exitoso']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Credenciales incorrectas']);
            }
            break;

        case 'logout':
            $auth->logout();
            echo json_encode(['success' => true, 'message' => 'Logout exitoso']);
            break;

        case 'check':
            echo json_encode(['logged_in' => $auth->isLoggedIn()]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
    }
    exit;
}
?>