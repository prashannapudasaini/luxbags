<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include database and model
include_once '../config/database.php';
include_once '../models/Category.php';

// Create database connection
$database = new Database();
$db = $database->getConnection();

// Initialize category model
$category = new Category($db);

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Process request
switch ($method) {
    case 'GET':
        $stmt = $category->read();
        $num = $stmt->rowCount();

        if ($num > 0) {
            $categories_arr = array();
            $categories_arr["records"] = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);

                $category_item = array(
                    "id" => $id,
                    "name" => $name,
                    "slug" => $slug,
                    "icon" => $icon,
                    "created_at" => $created_at
                );

                array_push($categories_arr["records"], $category_item);
            }

            http_response_code(RESPONSE_SUCCESS);
            echo json_encode($categories_arr);
        } else {
            http_response_code(RESPONSE_NOT_FOUND);
            echo json_encode(array("message" => "No categories found."));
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