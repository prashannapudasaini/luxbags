<?php
// File: backend/api/esewa_failed.php

include_once '../config/database.php';
include_once '../models/Payment.php';

$database = new Database();
$db = $database->getConnection();
$payment = new Payment($db);

if (isset($_GET['oid'])) {
    $order_id = $_GET['oid'];
    $payment->updateStatus($order_id, "failed");
    echo "❌ Payment failed for Order ID: " . htmlspecialchars($order_id);
} else {
    echo "⚠️ Payment failed but no order ID received.";
}
