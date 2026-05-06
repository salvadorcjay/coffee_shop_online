<?php
session_start();
$conn = new mysqli("localhost", "root", "", "coffee_shop");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    // Mahalaga: is_read = 0 para lumitaw ang badge sa customer
    $sql = "UPDATE orders SET status = '$status', is_read = 0 WHERE id = '$order_id'";
    
    if ($conn->query($sql)) {
        echo "Success";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>