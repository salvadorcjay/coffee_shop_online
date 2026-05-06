<?php
session_start();
$conn = new mysqli("localhost", "root", "", "coffee_shop");

if (isset($_SESSION['customer_id'])) {
    $uid = $_SESSION['customer_id'];
    // I-set ang is_read = 1 para sa lahat ng unread orders ng user na ito
    $sql = "UPDATE orders SET is_read = 1 WHERE customer_id = '$uid' AND is_read = 0";
    $conn->query($sql);
}
?>