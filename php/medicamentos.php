<?php
/**
 * CRUD completo para medicamentos
 * Requiere autenticación de administrador
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'auth.php';
require_once 'conexion.php';

class MedicamentosCRUD {
    private $db;
    private $auth;

    public function __construct() {
        $this->db = Conexion::getInstance();
        $this->auth = new Auth();
    }

    /**
     * Obtiene todos los medicamentos para administración
     */
    public function obtenerTodos() {
        try {
            $query = "SELECT id, nombre, precio, descripcion, stock, 
                             fecha_creacion, fecha_actualizacion 
                     FROM medicamentos 
                     ORDER BY nombre ASC";
            
            $resultados = $this->db->select($query);
            
            return [
                'success' => true,
                'data' => $resultados,
                'total' => count($resultados)
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Error al obtener medicamentos: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Obtiene un medicamento por ID
     */
    public function obtenerPorId($id) {
        try {
            $query = "SELECT * FROM medicamentos WHERE id = ?";
            $resultado = $this->db->select($query, [$id]);
            
            if ($resultado && count($resultado) > 0) {
                return [
                    'success' => true,
                    'data' => $resultado[0]
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Medicamento no encontrado'
                ];
            }

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Error al obtener medicamento: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Crea un nuevo medicamento
     */
    public function crear($datos) {
        try {
            // Validar datos requeridos
            if (empty($datos['nombre']) || empty($datos['precio'])) {
                return [
                    'success' => false,
                    'error' => 'Nombre y precio son requeridos'
                ];
            }

            // Validar precio
            if (!is_numeric($datos['precio']) || $datos['precio'] < 0) {
                return [
                    'success' => false,
                    'error' => 'El precio debe ser un número válido'
                ];
            }

            $query = "INSERT INTO medicamentos (nombre, precio, descripcion, stock) 
                     VALUES (?, ?, ?, ?)";
            
            $params = [
                trim($datos['nombre']),
                floatval($datos['precio']),
                trim($datos['descripcion'] ?? ''),
                intval($datos['stock'] ?? 0)
            ];

            if ($this->db->execute($query, $params)) {
                $id = $this->db->lastInsertId();
                
                return [
                    'success' => true,
                    'message' => 'Medicamento creado exitosamente',
                    'id' => $id
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Error al crear medicamento'
                ];
            }

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Error al crear medicamento: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Actualiza un medicamento existente
     */
    public function actualizar($id, $datos) {
        try {
            // Verificar que el medicamento existe
            $existe = $this->obtenerPorId($id);
            if (!$existe['success']) {
                return $existe;
            }

            // Validar datos
            if (empty($datos['nombre']) || empty($datos['precio'])) {
                return [
                    'success' => false,
                    'error' => 'Nombre y precio son requeridos'
                ];
            }

            if (!is_numeric($datos['precio']) || $datos['precio'] < 0) {
                return [
                    'success' => false,
                    'error' => 'El precio debe ser un número válido'
                ];
            }

            $query = "UPDATE medicamentos 
                     SET nombre = ?, precio = ?, descripcion = ?, stock = ?
                     WHERE id = ?";
            
            $params = [
                trim($datos['nombre']),
                floatval($datos['precio']),
                trim($datos['descripcion'] ?? ''),
                intval($datos['stock'] ?? 0),
                $id
            ];

            if ($this->db->execute($query, $params)) {
                return [
                    'success' => true,
                    'message' => 'Medicamento actualizado exitosamente'
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Error al actualizar medicamento'
                ];
            }

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Error al actualizar medicamento: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Elimina un medicamento
     */
    public function eliminar($id) {
        try {
            // Verificar que el medicamento existe
            $existe = $this->obtenerPorId($id);
            if (!$existe['success']) {
                return $existe;
            }

            $query = "DELETE FROM medicamentos WHERE id = ?";
            
            if ($this->db->execute($query, [$id])) {
                return [
                    'success' => true,
                    'message' => 'Medicamento eliminado exitosamente'
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Error al eliminar medicamento'
                ];
            }

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Error al eliminar medicamento: ' . $e->getMessage()
            ];
        }
    }
}

// Manejo de peticiones
$crud = new MedicamentosCRUD();
$method = $_SERVER['REQUEST_METHOD'];

// Para operaciones que requieren autenticación
if (in_array($method, ['POST', 'PUT', 'DELETE'])) {
    $crud->auth->requireAuth();
}

switch ($method) {
    case 'GET':
        $id = $_GET['id'] ?? null;
        
        if ($id) {
            $resultado = $crud->obtenerPorId($id);
        } else {
            $resultado = $crud->obtenerTodos();
        }
        
        echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            echo json_encode([
                'success' => false,
                'error' => 'Datos JSON inválidos'
            ]);
            break;
        }

        $resultado = $crud->crear($input);
        echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
        break;

    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $_GET['id'] ?? null;
        
        if (!$id || !$input) {
            echo json_encode([
                'success' => false,
                'error' => 'ID y datos son requeridos'
            ]);
            break;
        }

        $resultado = $crud->actualizar($id, $input);
        echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            echo json_encode([
                'success' => false,
                'error' => 'ID es requerido'
            ]);
            break;
        }

        $resultado = $crud->eliminar($id);
        echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
        break;

    default:
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'error' => 'Método no permitido'
        ]);
}
?>