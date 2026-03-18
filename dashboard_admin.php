<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php"); // redirect if not logged in
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - PrimeCare</title>
<link rel="stylesheet" href="assets/style.css">

</head>
<body>

<!-- HEADER -->
<div class="dashboard-header">
    <h2>Welcome, <?php echo $_SESSION['admin_name']; ?>!</h2>
    <a href="logout.php">Logout</a>
</div>

<!-- DASHBOARD CONTENT -->
<div class="dashboard-container">
    <div class="card">
        <h3>Total Admins</h3>
        <?php
        include "config/database.php";
        $result = $conn->query("SELECT COUNT(*) AS total FROM admins");
        $row = $result->fetch_assoc();
        echo "<p>".$row['total']."</p>";
        ?>
    </div>

    <div class="card">
        <h3>Recent Admins</h3>
        <?php
        $result = $conn->query("SELECT name, email, created_at FROM admins ORDER BY created_at DESC LIMIT 5");
        echo "<ul>";
        while($row = $result->fetch_assoc()){
            echo "<li>".$row['name']." (".$row['email'].") - ".date("M d, Y H:i", strtotime($row['created_at']))."</li>";
        }
        echo "</ul>";
        ?>
    </div>

    <div class="card">
        <h3>Quick Actions</h3>
        <ul>
            <li><a href="admin_register.php">Add New Admin</a></li>
            <li><a href="#">View Logs</a></li>
            <li><a href="#">Manage Appointments</a></li>
        </ul>
    </div>
</div>

</body>
</html>