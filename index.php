<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PrimeCare Medical Clinic</title>

<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- HEADER / NAVBAR -->
<header class="navbar">
    <h2>PrimeCare Medical Clinic</h2>
    <button class="login-btn" id="loginBtn">Login</button>
</header>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-content">
        <h1>Your Health, Our Priority.</h1>
        <p>Book appointments easily and manage your medical visits online with PrimeCare Medical Clinic.</p>
        <div class="hero-buttons">
            <a href="#" class="primary-btn" id="loginBtnHero">Book Appointment</a>
            <a href="#about" class="secondary-btn">Learn More</a>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about" class="about">
    <div class="about-container">
        <div class="about-text">
            <h2>About Our Clinic</h2>
            <p>
                PrimeCare Medical Clinic provides quality healthcare services 
                with professional doctors and modern medical facilities.
                Our online system makes appointment scheduling easier and faster.
            </p>
        </div>
    </div>
</section>

<!-- SERVICES SECTION -->
<section class="services">
    <h2>Our Services</h2>
    <div class="service-cards">
        <div class="card">
            <h3>General Checkup</h3>
            <p>Routine health examinations and consultations.</p>
        </div>
        <div class="card">
            <h3>Pediatrics</h3>
            <p>Healthcare services for infants and children.</p>
        </div>
        <div class="card">      
            <h3>Laboratory</h3>
            <p>Accurate and fast diagnostic laboratory services.</p>
        </div>
        <div class="card">
            <h4>Consultation</h4>
            <p>Expert medical advice from specialized practitioners.</p>         
        </div>
        
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact">
    <h2>Contact Us</h2>
    <p><Address>Punta Engaño, Lapu Lapu City</Address></p>
    <p><Email>primecareclinic@gmail.com</Email:> </p>
    <p><Phone>0912 345 6789</Phone></p>
</section>

<!-- LOGIN MODAL -->
<div id="loginModal" class="modal">
    <div class="modal-content login-box">
        <span class="close" id="closeModal">&times;</span>
        <h2>Login</h2>

        <form id="loginForm" method="POST" action="ajax/login_process.php">
             <input type="email" name="email" placeholder="Email" required>
   <div class="password-field">
    <input type="password" id="password" name="password" placeholder="Password" required>
    <span class="toggle-password" onclick="togglePassword()">👁️</span>
</div>

<div class="forgot-text">
    <a href="forgot_password.php" onclick="openForgot(); return false;">Forgot Password?</a>
</div>

            <button type="submit" class="primary-btn full-width">Login</button>
        </form>

        <p class="register-text">
            Don't have an account? <a href="project/user_register.php" id="showRegister">Register</a>
        </p>

        <p id="loginMessage"></p>
    </div>
</div>

<!-- FORGOT PASSWORD MODAL -->
<div class="modal" id="forgotModal">

<div class="modal-content">

<span class="close" onclick="closeForgot()">&times;</span>

<h2>Forgot Password</h2>

<form id="forgotForm">

<input type="email" name="email" placeholder="Enter your email" required>

<button type="submit">Send Reset Link</button>

</form>

<div class="register-text">
    Remember your password? <a href="index.php" onclick="backToLogin()">Login</a>
</div>

</div>
</div>


<!-- REGISTER MODAL -->
<div id="registerModal" class="modal">
  <div class="modal-content">
    <span class="close" id="closeRegister">&times;</span>
    <h2>Create Account</h2>
    
    <!-- REGISTER FORM -->
    <form id="registerForm" method="POST">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" placeholder="Password" required>
     <span class="toggle-password" onclick="togglePassword()">👁</span>
      
      <!-- Make sure this button is inside the form -->
      <button type="submit" id="regBtn">Create Account</button>
    </form>

    <p class="register-text">
      Already have an account? <a href="index.php" id="showLogin">Login here</a>
    </p>

    <p id="registerMessage"></p>
  </div>
</div>
</body>
<!-- JS -->
<script src="assets/script.js"></script>
</body>
</html>

<?php
$error_message = "";
if(isset($_GET['error'])){
    switch($_GET['error']){
        case "incorrect-password": $error_message = "Incorrect password!"; break;
        case "user-not-found": $error_message = "User not found!"; break;
        case "missing-fields": $error_message = "Please enter email and password."; break;
    }
}
?>
<p id="loginMessage" style="color:#af1d2c;"><?php echo $error_message; ?></p>