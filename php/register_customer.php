<?php
include("../database/db.php");

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// DEFAULT IMAGE
$profile_pic = "default.png"; 

// CHECK KUNG MAY INUPLOAD NA PICTURE
if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
    $target_dir = "../images/profile/"; // Ang folder mo
    
    // Siguraduhin na exist ang folder
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

    $file_ext = pathinfo($_FILES["profile_pic"]["name"], PATHINFO_EXTENSION);
    $new_filename = $username . "_" . time() . "." . $file_ext; // Unique filename
    $target_file = $target_dir . $new_filename;

    if(move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
        $profile_pic = $new_filename;
    }
}

if(empty($username) || empty($email) || empty($password)){
    echo "All fields are required";
    exit();
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// ISAMA ANG profile_pic SA SQL INSERT
$sql = "INSERT INTO customers (username, email, password, profile_pic) 
        VALUES ('$username', '$email', '$hashedPassword', '$profile_pic')";

if(mysqli_query($conn, $sql)){
    echo "success";
} else {
    echo "Username or Email already exists";
}

mysqli_close($conn);
?>