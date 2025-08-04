<?php
/**
 * API endpoint para búsqueda de medicamentos
 * Permite búsqueda por nombre con diferentes criterios
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'conexion.php';

class BuscadorMedicamentos {
    private $db;

    public function __construct() {
        $this->db = Conexion::getInstance();
    }

    /**
     * Busca medicamentos por nombre
     */
    public function buscar($termino, $limite = 20) {
        try {
            $termino = trim($termino);
            
            if (empty($termino)) {
                return $this->obtenerTodos($limite);
            }

            // Búsqueda con LIKE para coincidencias parciales
            $query = "SELECT id, nombre, precio, descripcion, stock 
                     FROM medicamentos 
                     WHERE nombre LIKE ? OR descripcion LIKE ?
                     ORDER BY 
                        CASE 
                            WHEN nombre LIKE ? THEN 1
                            WHEN nombre LIKE ? THEN 2
                            ELSE 3
                        END,
                        nombre ASC
                     LIMIT ?";

            $searchTerm = '%' . $termino . '%';
            $exactStart = $termino . '%';
            
            $params = [
                $searchTerm,
                $searchTerm,
                $exactStart,
                $searchTerm,
                $limite
            ];

            $resultados = $this->db->select($query, $params);
            
            return [
                'success' => true,
                'data' => $resultados,
                'total' => count($resultados),
                'termino' => $termino
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Error en la búsqueda: ' . $e->getMessage(),
                'data' => []
            ];
        }
    }

    /**
     * Obtiene todos los medicamentos (cuando no hay término de búsqueda)
     */
    public function obtenerTodos($limite = 20) {
        try {
            $query = "SELECT id, nombre, precio, descripcion, stock 
                     FROM medicamentos 
                     ORDER BY nombre ASC 
                     LIMIT ?";
            
            $resultados = $this->db->select($query, [$limite]);
            
            return [
                'success' => true,
                'data' => $resultados,
                'total' => count($resultados),
                'termino' => ''
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Error al obtener medicamentos: ' . $e->getMessage(),
                'data' => []
            ];
        }
    }

    /**
     * Obtiene un medicamento por ID
     */
    public function obtenerPorId($id) {
        try {
            $query = "SELECT id, nombre, precio, descripcion, stock 
                     FROM medicamentos 
                     WHERE id = ?";
            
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
}

// Manejo de la petición
$buscador = new BuscadorMedicamentos();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $termino = $_GET['q'] ?? $_GET['termino'] ?? '';
    $limite = intval($_GET['limite'] ?? 20);
    $id = $_GET['id'] ?? null;

    if ($id) {
        // Búsqueda por ID específico
        $resultado = $buscador->obtenerPorId($id);
    } else {
        // Búsqueda por término
        $resultado = $buscador->buscar($termino, $limite);
    }

    echo json_encode($resultado, JSON_UNESCAPED_UNICODE);

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $termino = $input['termino'] ?? $input['q'] ?? '';
    $limite = intval($input['limite'] ?? 20);

    $resultado = $buscador->buscar($termino, $limite);
    echo json_encode($resultado, JSON_UNESCAPED_UNICODE);

} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Método no permitido'
    ]);
}
?>