<?php
session_start();
include '../database/db.php'; // Siguraduhin na may connection ka rito ($conn)

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM customers WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Dito iche-check kung tama ang password
        if (password_verify($password, $row['password'])) {
            
            // ✅ DITO MO ILALAGAY ANG SESSION PAG TAMA ANG LOGIN
            $_SESSION['customer_id'] = $row['id']; 
            $_SESSION['customer_name'] = $row['username'];
            $_SESSION['profile_pic'] = $row['profile_pic'];
            
            echo "success"; // Ito ang babasahin ng JavaScript mo
        } else {
            echo "Invalid username or password";
        }
    } else {
        echo "Invalid username or password";
    }
    exit(); // Para hindi na niya i-print yung HTML sa baba pag POST request
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Coffee Shop - Customer Login</title>
  <link rel="stylesheet" href="css/login.css">
</head>
<body>
  <div class="modal">
    <div class="modal-content">
      <img src="images/logo.png" class="logo" alt="Coffee Shop Logo">
      <h2>Customer Login</h2>
      <form action="php/login_customer.php" method="POST">
        <input type="text" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
      </form>
      <a href="php/register_customer.php">Register</a>
      <hr>
      <h2>Admin Login</h2>
      <form action="php/login_admin.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
      </form>
    </div>
  </div>
</body>
</html>
