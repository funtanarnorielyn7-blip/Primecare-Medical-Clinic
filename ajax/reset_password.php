<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $token = $_POST['token'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check token validity
    $stmt = $conn->prepare("SELECT id FROM users WHERE reset_token=? AND token_expiry > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 0){
        echo "Invalid or expired token";
        exit;
    }

    // Update password
    $update = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, token_expiry=NULL WHERE reset_token=?");
    $update->bind_param("ss", $password, $token);
    $update->execute();

    echo "Password updated successfully";
}
?>