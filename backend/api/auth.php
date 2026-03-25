<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include database and auth controller
include_once '../config/database.php';
include_once '../controllers/AuthController.php';

// Create database connection
$database = new Database();
$db = $database->getConnection();

// Initialize auth controller
$auth = new AuthController($db);

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Process request
switch ($method) {
    case 'POST':
        // Register or login
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (isset($data['action'])) {
            if ($data['action'] == 'register') {
                // Register user
                $result = $auth->register($data);
                http_response_code($result['status']);
                echo json_encode($result);
            } else if ($data['action'] == 'login') {
                // Login user
                $result = $auth->login($data['email'], $data['password']);
                http_response_code($result['status']);
                echo json_encode($result);
            } else if ($data['action'] == 'admin_login') {
                // Admin login
                $result = $auth->adminLogin($data['email'], $data['password']);
                http_response_code($result['status']);
                echo json_encode($result);
            } else {
                http_response_code(RESPONSE_BAD_REQUEST);
                echo json_encode(array("message" => "Invalid action."));
            }
        } else {
            http_response_code(RESPONSE_BAD_REQUEST);
            echo json_encode(array("message" => "Action not specified."));
        }
        break;
    
    case 'GET':
        // Validate token
        if (isset($_GET['token'])) {
            $result = $auth->validateToken($_GET['token']);
            http_response_code($result['status']);
            echo json_encode($result);
        } else {
            http_response_code(RESPONSE_BAD_REQUEST);
            echo json_encode(array("message" => "Token not provided."));
        }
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