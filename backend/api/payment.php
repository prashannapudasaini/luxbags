<?php
// File: backend/api/payment.php

// Allow cross-origin (if frontend is separate)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include database and controllers
include_once '../config/database.php';
include_once '../controllers/PaymentController.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Initialize controller
$paymentController = new PaymentController($db);

// Handle request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Support both raw JSON and form-data
    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    if (!$data) {
        // If not JSON, check regular form POST
        $data = $_POST;
    }

    if (!empty($data['amount']) && !empty($data['payment_method']) && $data['payment_method'] === "esewa") {
        $paymentController->processEsewa($data); // this will redirect
    } else {
        echo "⚠️ Invalid request. Please provide amount, user_id and payment_method.";
    }
} else {
    echo "⚠️ Only POST method is allowed.";
}
