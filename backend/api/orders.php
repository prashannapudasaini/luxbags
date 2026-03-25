<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include database and controllers
include_once '../config/database.php';
include_once '../controllers/OrderController.php';
include_once '../controllers/AuthController.php';

// Create database connection
$database = new Database();
$db = $database->getConnection();

// Initialize controllers
$order = new OrderController($db);
$auth = new AuthController($db);

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Process request
switch ($method) {
    case 'GET':
        // Check if token is provided
        if (!isset($_GET['token'])) {
            http_response_code(RESPONSE_UNAUTHORIZED);
            echo json_encode(array("message" => "Authentication required."));
            break;
        }
        
        $token_result = $auth->validateToken($_GET['token']);
        if ($token_result['status'] != RESPONSE_SUCCESS) {
            http_response_code(RESPONSE_UNAUTHORIZED);
            echo json_encode(array("message" => "Invalid token."));
            break;
        }
        
        // Check if user is admin
        $is_admin = $token_result['user']['is_admin'];
        
        if (isset($_GET['id'])) {
            // Get single order
            if ($is_admin) {
                $result = $order->readOne($_GET['id']);
            } else {
                $result = $order->readOne($_GET['id'], $token_result['user']['id']);
            }
            http_response_code($result['status']);
            echo json_encode($result);
        } else {
            if ($is_admin) {
                // Get all orders (admin)
                $result = $order->readAll();
            } else {
                // Get user orders
                $result = $order->read($token_result['user']['id']);
            }
            http_response_code($result['status']);
            echo json_encode($result);
        }
        break;
    
    case 'POST':
        // Check if token is provided
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['token'])) {
            http_response_code(RESPONSE_UNAUTHORIZED);
            echo json_encode(array("message" => "Authentication required."));
            break;
        }
        
        $token_result = $auth->validateToken($data['token']);
        if ($token_result['status'] != RESPONSE_SUCCESS) {
            http_response_code(RESPONSE_UNAUTHORIZED);
            echo json_encode(array("message" => "Invalid token."));
            break;
        }
        
        // Create order
        $result = $order->create($token_result['user']['id'], $data);
        http_response_code($result['status']);
        echo json_encode($result);
        break;
    
    case 'PUT':
        // Check if token is provided and user is admin
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['token'])) {
            http_response_code(RESPONSE_UNAUTHORIZED);
            echo json_encode(array("message" => "Admin access required."));
            break;
        }
        
        $token_result = $auth->validateToken($data['token']);
        if ($token_result['status'] != RESPONSE_SUCCESS || !$token_result['user']['is_admin']) {
            http_response_code(RESPONSE_UNAUTHORIZED);
            echo json_encode(array("message" => "Admin access required."));
            break;
        }
        
        // Update order status
        $result = $order->updateStatus($data['id'], $data['status'], $data['tracking_number'] ?? null);
        http_response_code($result['status']);
        echo json_encode($result);
        break;
    
    case 'OPTIONS':
        http_response_code(200);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed."));
        break;
}
?>