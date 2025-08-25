<?php
session_start();
require_once 'config.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Please login to update cart'
    ]);
    exit;
}

// Get POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Debug log
error_log("Received data: " . print_r($data, true));

if (!$data || !isset($data['recipe_id']) || !isset($data['action'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid data received'
    ]);
    exit;
}

try {
    if ($data['action'] === 'increase') {
        // Increase quantity
        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND recipe_id = ?");
        $stmt->execute([$_SESSION['user_id'], $data['recipe_id']]);
    } else {
        // Decrease quantity
        $stmt = $conn->prepare("UPDATE cart SET quantity = GREATEST(quantity - 1, 0) WHERE user_id = ? AND recipe_id = ?");
        $stmt->execute([$_SESSION['user_id'], $data['recipe_id']]);
        
        // Remove item if quantity is 0
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND recipe_id = ? AND quantity = 0");
        $stmt->execute([$_SESSION['user_id'], $data['recipe_id']]);
    }

    // Get updated cart count
    $stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_count = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    echo json_encode([
        'success' => true,
        'message' => 'Cart updated successfully',
        'cart_count' => $cart_count
    ]);

} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?> 