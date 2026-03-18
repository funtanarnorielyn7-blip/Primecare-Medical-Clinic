<?php
require '../config/database.php'; // Database connection

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
   

    if (empty($name) || empty($email) || empty($password) ) {
        $message = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address!";
   
    } else {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Email already registered!";
        } else {

            $role = "patient"; // default role

            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hashed, $role);

            if ($stmt->execute()) {
                $message = "Registration successful! <a href='../index.php'>Login here</a>";
            } else {
                $message = "Error registering. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - PrimeCare Medical Clinic</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="register-container">

<h2>Create Account</h2>

<?php if ($message) { echo "<p class='message'>$message</p>"; } ?>

<form method="POST" action="">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <button type="submit" id="regBtn">Create Account</button>
</form>

<p>Already have an account? <a href="../index.php">Login here</a></p>

</div>
</body>
</html>