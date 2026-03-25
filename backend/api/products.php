<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include database and controllers
include_once '../config/database.php';
include_once '../controllers/ProductController.php';
include_once '../controllers/AuthController.php';

// Create database connection
$database = new Database();
$db = $database->getConnection();

// Initialize controllers
$product = new ProductController($db);
$auth = new AuthController($db);

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Process request
switch ($method) {
    case 'GET':
        // Check if token is provided for admin actions
        $is_admin = false;
        if (isset($_GET['token'])) {
            $token_result = $auth->validateToken($_GET['token']);
            if ($token_result['status'] == RESPONSE_SUCCESS) {
                $is_admin = $token_result['user']['is_admin'];
            }
        }
        
        if (isset($_GET['id'])) {
            // Get single product
            $result = $product->readOne($_GET['id']);
            http_response_code($result['status']);
            echo json_encode($result);
        } else if (isset($_GET['category'])) {
            // Get products by category
            $result = $product->readByCategory($_GET['category']);
            http_response_code($result['status']);
            echo json_encode($result);
        } else if (isset($_GET['featured'])) {
            // Get featured products
            $result = $product->readFeatured();
            http_response_code($result['status']);
            echo json_encode($result);
        } else if (isset($_GET['new'])) {
            // Get new products
            $result = $product->readNew();
            http_response_code($result['status']);
            echo json_encode($result);
        } else if (isset($_GET['search'])) {
            // Search products
            $result = $product->search($_GET['search']);
            http_response_code($result['status']);
            echo json_encode($result);
        } else {
            // Get all products
            $result = $product->read();
            http_response_code($result['status']);
            echo json_encode($result);
        }
        break;
    
    case 'POST':
        // Check if token is provided and user is admin
        if (!isset($_POST['token'])) {
            http_response_code(RESPONSE_UNAUTHORIZED);
            echo json_encode(array("message" => "Admin access required."));
            break;
        }
        
        $token_result = $auth->validateToken($_POST['token']);
        if ($token_result['status'] != RESPONSE_SUCCESS || !$token_result['user']['is_admin']) {
            http_response_code(RESPONSE_UNAUTHORIZED);
            echo json_encode(array("message" => "Admin access required."));
            break;
        }
        
        // Create product
        $result = $product->create($_POST, $_FILES['image'] ?? null);
        http_response_code($result['status']);
        echo json_encode($result);
        break;
    
    case 'PUT':
        // Check if token is provided and user is admin
        parse_str(file_get_contents("php://input"), $put_data);
        
        if (!isset($put_data['token'])) {
            http_response_code(RESPONSE_UNAUTHORIZED);
            echo json_encode(array("message" => "Admin access required."));
            break;
        }
        
        $token_result = $auth->validateToken($put_data['token']);
        if ($token_result['status'] != RESPONSE_SUCCESS || !$token_result['user']['is_admin']) {
            http_response_code(RESPONSE_UNAUTHORIZED);
            echo json_encode(array("message" => "Admin access required."));
            break;
        }
        
        // Update product
        $result = $product->update($put_data['id'], $put_data);
        http_response_code($result['status']);
        echo json_encode($result);
        break;
    
    case 'DELETE':
        // Check if token is provided and user is admin
        parse_str(file_get_contents("php://input"), $delete_data);
        
        if (!isset($delete_data['token'])) {
            http_response_code(RESPONSE_UNAUTHORIZED);
            echo json_encode(array("message" => "Admin access required."));
            break;
        }
        
        $token_result = $auth->validateToken($delete_data['token']);
        if ($token_result['status'] != RESPONSE_SUCCESS || !$token_result['user']['is_admin']) {
            http_response_code(RESPONSE_UNAUTHORIZED);
            echo json_encode(array("message" => "Admin access required."));
            break;
        }
        
        // Delete product
        $result = $product->delete($delete_data['id']);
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