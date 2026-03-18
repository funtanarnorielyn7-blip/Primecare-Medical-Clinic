<?php
session_start();
include "config/database.php"; // your DB connection

if(isset($_POST['email'], $_POST['password'])){
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM admins WHERE email='$email'");
    if($result->num_rows == 1){
        $admin = $result->fetch_assoc();
        if(password_verify($password, $admin['password'])){
            // Login successful
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit(); // make sure script stops here
        } else {
            echo "Incorrect password";
        }
    } else {
        echo "Admin not found";
    }
}
?>