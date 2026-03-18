<?php
session_start();
require "../config/database.php";

if(isset($_POST['email'], $_POST['password'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){
            // Save session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            // Return role to JavaScript for redirect
            echo $user['role'];
            exit();

        } else {
            // Always show generic error
            echo "Incorrect password";
            exit();
        }

    } else {
        // Generic error if user not found
        echo "Incorrect password";
        exit();
    }

} else {
    echo "Incorrect password";
    exit();
}
?>