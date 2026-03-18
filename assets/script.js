// Run after page loads
document.addEventListener("DOMContentLoaded", function () {

    /* -----------------------------
       Smooth Scroll
    ----------------------------- */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener("click", function (e) {

            const target = document.querySelector(this.getAttribute("href"));

            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: "smooth"
                });
            }

        });
    });


    /* -----------------------------
       MODALS
    ----------------------------- */

    const loginBtn = document.getElementById("loginBtn");
    const loginModal = document.getElementById("loginModal");
    const closeModal = document.getElementById("closeModal");

    const showRegister = document.getElementById("showRegister");
    const registerModal = document.getElementById("registerModal");
    const closeRegister = document.getElementById("closeRegister");

    const showLogin = document.getElementById("showLogin");

    // Open login modal
    if(loginBtn){
        loginBtn.addEventListener("click", function(){
            loginModal.style.display = "flex";
        });
    }

    // Close login modal
    if(closeModal){
        closeModal.addEventListener("click", function(){
            loginModal.style.display = "none";
        });
    }

    // Open register modal
    if(showRegister){
        showRegister.addEventListener("click", function(e){
            e.preventDefault();
            loginModal.style.display = "none";
            registerModal.style.display = "flex";
        });
    }

    // Close register modal
    if(closeRegister){
        closeRegister.addEventListener("click", function(){
            registerModal.style.display = "none";
        });
    }

    // Switch back to login
    if(showLogin){
        showLogin.addEventListener("click", function(e){
            e.preventDefault();
            registerModal.style.display = "none";
            loginModal.style.display = "flex";
        });
    }

    // Close modal when clicking outside
    window.addEventListener("click", function(e){
        if(e.target === loginModal) loginModal.style.display = "none";
        if(e.target === registerModal) registerModal.style.display = "none";
    });

/*password toggle*/
function togglePassword(){
const password = document.getElementById("password");

if(password.type === "password"){
    password.type = "text";
}else{
    password.type = "password";
}
}

function togglePassword(){
    const password = document.getElementById("password");
    const icon = document.querySelector(".toggle-password");

    if(password.type === "password"){
        password.type = "text";
        icon.textContent = "🙈";
    } else {
        password.type = "password";
        icon.textContent = "👁️";
    }
}
    /* LOGIN AJAX */

    const loginForm = document.getElementById("loginForm");

    if(loginForm){

        loginForm.addEventListener("submit", function(e){

            e.preventDefault();

            const formData = new FormData(loginForm);

         fetch("ajax/login_process.php", {
    method: "POST",
    body: formData
})
.then(res => res.text())
.then(data => {

    data = data.trim();

    if(data === "admin"){
        window.location = "dashboard_admin.php";
    }
    else if(data === "doctor"){
        window.location = "dashboard_doctor.php";
    }
    else if(data === "secretary"){
        window.location = "dashboard_secretary.php";
    }
    else if(data === "patient"){
        window.location = "dashboard_patient.php";
    }
    else{
        document.getElementById("loginMessage").innerText = data;
    }

});

        });

    }

});


// OPEN FORGOT MODAL
function openForgot(){
    document.getElementById("loginModal").style.display = "none";
    document.getElementById("forgotModal").style.display = "flex";
}

// CLOSE FORGOT
function closeForgot(){
    document.getElementById("forgotModal").style.display = "none";
}

// BACK TO LOGIN
function backToLogin(){
    document.getElementById("forgotModal").style.display = "none";
    document.getElementById("loginModal").style.display = "flex";
}
document.getElementById("forgotForm").addEventListener("submit", function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch("ajax/forgot_password.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
    });
});

/*REGISTER AJAX*/

const registerForm = document.getElementById("registerForm");

if(registerForm){
    registerForm.addEventListener("submit", function(e){
        e.preventDefault(); // prevent page refresh

        const formData = new FormData(registerForm);

        fetch("ajax/register_process.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(data => {
            data = data.trim();

            const msg = document.getElementById("registerMessage");

            if(data === "success"){
                msg.innerText = "Registration successful!";
                registerForm.reset();

                // Switch to login modal after 1.5s
                setTimeout(() => {
                    registerModal.style.display = "none";
                    loginModal.style.display = "flex";
                }, 1500);
            } else {
                // Show error returned by PHP
                msg.innerText = data;
            }
        })
        .catch(err => console.error(err));
    });
}

        
/* SIDEBAR TOGGLE */

const menuBtn = document.getElementById("menuBtn");
const sidebar = document.getElementById("sidebar");

menuBtn.addEventListener("click", () => {
    sidebar.classList.toggle("closed");
});


/* PROFILE DROPDOWN */

const profileBtn = document.querySelector(".profile-btn");
const dropdownMenu = document.querySelector(".dropdown-menu");

profileBtn.addEventListener("click", () => {

    if(dropdownMenu.style.display === "block"){
        dropdownMenu.style.display = "none";
    }else{
        dropdownMenu.style.display = "block";
    }

});


/* CLOSE DROPDOWN WHEN CLICK OUTSIDE */

window.addEventListener("click", function(e){

    if(!e.target.closest(".profile-menu")){
        dropdownMenu.style.display = "none";
    }

});