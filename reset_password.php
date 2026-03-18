<?php
require '../config/database.php';

$token = $_GET['token'] ?? '';

?>

<form method="POST">

<input type="hidden" name="token" value="<?php echo $token; ?>">

<input type="password" name="password" placeholder="New Password" required>

<button type="submit">Reset Password</button>

</form>