<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

if($_SESSION['user_role'] != 'patient'){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Dashboard</title>
<link rel="stylesheet" href="assets/patientdashboard.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

<h2>PrimeCare Medical Clinic</h2>

<ul> 

<li>Dashboard</li>
<li>Book Appointment</li> 
<li>My Appointments</li> 
<li>History</li> 

</ul>

</div>


<!-- MAIN AREA -->
<div class="main">

<!-- TOPBAR -->
<div class="topbar">

<button class="menu-btn" id="menuBtn">☰</button>

<div class="welcome">
Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
</div>

<div class="top-right">

<!-- Notifications -->
<div class="notification-box">
<span class="bell">🔔</span>
<span class="notif-count">3</span>
</div>

<!-- Profile Dropdown -->
<div class="profile-menu">

<div class="profile-btn">
<?php echo htmlspecialchars($_SESSION['user_name']); ?> ▼
</div>

<div class="dropdown-menu">
<div> <a href="#">View Profile</a> </div>
<div> <a href="#">Settings</a> </div>
<div> <a href="/auth/logout.php">Logout</a></div>




</div>

</div>

</div>

</div>


<!-- CONTENT -->
<div class="content">

<h2>Upcoming Appointments</h2>

<div class="cards">

<div class="card">
<h3>Dental Checkup</h3>
<p>Date: May 20</p>
<p>Time: 10:00 AM</p>
</div>

<div class="card">
<h3>General Consultation</h3>
<p>Date: May 25</p>
<p>Time: 2:00 PM</p>
</div>

</div>


<h2>Appointment History</h2>

<div class="history">

<div class="history-item">
General Checkup - Completed
</div>

<div class="history-item">
Eye Consultation - Completed
</div>

</div>


<div class="cta">
<button>Book New Appointment</button>
</div>

</div>

</div>

<script src="assets/script.js"></script>

</body>
</html>