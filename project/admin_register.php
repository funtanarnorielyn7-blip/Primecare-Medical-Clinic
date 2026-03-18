<?php
// Database connection
$conn = new mysqli("localhost", "username", 
"password", "primecare_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['name'], $_POST['email'], $_POST['password'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // HASH PASSWORD

    // Check if email already exists
    $check = $conn->query("SELECT id FROM admins WHERE email='$email'");
    if($check->num_rows > 0){
        echo "Email already registered.";
    } else {
        $insert = $conn->query("INSERT INTO admins (name, email, password) VALUES ('$name', '$email', '$password')");
        if($insert){
            echo "Admin registered successfully.";
        } else {
            echo "Error: ".$conn->error;
        }
    }
}
?>