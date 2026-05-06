<?php
session_start();
$conn = new mysqli("localhost", "root", "", "coffee_shop");

// Siguraduhin na naka-login ang customer at may POST data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['customer_id'])) {
    $customer_id = $_SESSION['customer_id'];
    $items = $_POST['items'];
    $total = $_POST['total'];
    
    // 🔥 DITO ANG DAGDAG: Kunin ang payment method mula sa POST data
    // Gagamit tayo ng ?? 'Cash' para kung sakaling walang napasa, 'Cash' ang default.
    $payment_method = $_POST['payment_method'] ?? 'Cash';

    // I-update ang prepared statement para isama ang payment_method column
    // Ang "isds" ay: i (integer), s (string), d (double/decimal), s (string)
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, items, total_amount, payment_method, status) VALUES (?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("isds", $customer_id, $items, $total, $payment_method);
    
    if ($stmt->execute()) {
        echo "Success";
    } else {
        echo "Error: " . $conn->error;
    }
    
    $stmt->close();
}
$conn->close();
?>