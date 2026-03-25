<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include database and controllers
include_once '../config/database.php';
include_once '../controllers/CartController.php';
include_once '../controllers/AuthController.php';

// Create database connection
$database = new Database();
$db = $database->getConnection();

// Initialize controllers
$cart = new CartController($db);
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
        
        // Get cart items
        $result = $cart->read($token_result['user']['id']);
        http_response_code($result['status']);
        echo json_encode($result);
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
        
        // Add to cart
        $quantity = isset($data['quantity']) ? $data['quantity'] : 1;
        $result = $cart->add($token_result['user']['id'], $data['product_id'], $quantity);
        http_response_code($result['status']);
        echo json_encode($result);
        break;
    
    case 'PUT':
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
        
        // Update cart item
        $result = $cart->update($data['id'], $data['quantity']);
        http_response_code($result['status']);
        echo json_encode($result);
        break;
    
    case 'DELETE':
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
        
        if (isset($data['clear_all']) && $data['clear_all']) {
            // Clear cart
            $result = $cart->clear($token_result['user']['id']);
        } else {
            // Remove item from cart
            $result = $cart->delete($data['id']);
        }
        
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