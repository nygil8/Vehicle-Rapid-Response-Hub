<?php
session_start();
if (isset($_SESSION['registration_message'])) {
    echo $_SESSION['registration_message'];
    unset($_SESSION['registration_message']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Open+Sans:wght@200;300;400;500;600;700&display=swap");

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Open Sans", sans-serif;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #6b73ff 0%, #000dff 100%);
            overflow: hidden;
            color: #fff;
        }

        body::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background: url("images/car_fi.webp");
            background-position: center;
            background-size: cover;
            /* filter: blur(10px); */
            z-index: -2;
            /* opacity: 0.4; */
        }

        .container {
            position: relative;
            z-index: 1;
            backdrop-filter: blur(20px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 400px;
            width: 100%;
            margin: 20px;
            margin-top: 60px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
            color: #ffffff;
        }

        .input-field {
            position: relative;
            margin-bottom: 30px;
        }

        .input-field label {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            color: #ffffff;
            pointer-events: none;
            transition: 0.3s ease;
            opacity: 0.7;
        }

        .input-field input,
        .input-field select {
            width: 100%;
            padding: 15px 10px;
            border: none;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.1);
            color:black;
            font-size: 1rem;
            transition: 0.3s ease;
        }

        .input-field input:focus,
        .input-field select:focus {
            outline: none;
            border-bottom: 2px solid #6b73ff;
        }

        .input-field input:focus~label,
        .input-field select:focus~label {
            top: -10px;
            font-size: 0.8rem;
            opacity: 1;
        }

        .input-field .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #fff;
        }

        .toggle-password:hover {
            color: #6b73ff;
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 5px;
            background-color: #6b73ff;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background-color: #4b5bff;
        }

        .register {
            text-align: center;
            margin-top: 20px;
        }

        .register a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
        }

        .register a:hover {
            text-decoration: underline;
            color: #6b73ff;
        }

        /* Glassmorphism navbar styling */
        header {
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            background-color: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            color: #fff;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo a {
            color: #fff;
            text-decoration: none;
            font-size: 24px;
            font-weight: 600;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 20px;
        }

        .nav-links li a {
            color: #fff;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 5px;
            transition: 0.3s ease;
        }

        .nav-links li a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .register-button {
            background-color: #6b73ff;
            color: #fff;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .register-button:hover {
            background-color: #4b5bff;
        }

        /* Mobile menu */
        .mobile-menu {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .mobile-menu div {
            width: 25px;
            height: 3px;
            background-color: #fff;
            margin: 4px;
        }
        .message-box {
            padding: 10px 15px;
            margin: 20px 0;
            border-radius: 5px;
            color: white; /* Text color */
        }
        .success {
            background-color: #28a745; /* Green for success messages */
        }
        .info {
            background-color: #17a2b8; /* Teal for info messages */
        }
        .error {
            background-color: #dc3545; /* Red for error messages */
        }
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                align-items: flex-start;
            }

            .nav-links {
                flex-direction: column;
                display: none;
                width: 100%;
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links li {
                width: 100%;
                text-align: left;
                margin: 10px 0;
            }

            .mobile-menu {
                display: flex;
            }
        }
    </style>
</head>

<body>
    <header>
        <nav class="nav">
            <div class="logo">
                <a href="/index.php">VRR HUB</a>
            </div>
           
            <ul class="nav-links">
                <li><a href="phps/home.php" class="current">Home</a></li>
                <li><a href="phps/about_us.php">About</a></li>
                <li><a href="phps/service.php">Services</a></li>
                <li><a href="phps/contact.php">Contact Us</a></li>
                <li><a href="phps/shop.php" class="register-button">Shop Register</a></li>
                
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2>Login</h2>
        <div id="error-message" class="error"></div>
        <form id="login-form" onsubmit="return validateForm()" method="post">
            <div class="input-field">
                <select id="role" name="role" required>
                    <option value="" disabled selected>Select a role</option>
                    <option value="admin">Admin</option>
                    <option value="shop">Shop</option>
                    <option value="user">User</option>
                </select>
            </div>
            <div class="input-field">
                <input type="text" id="username" name="username" required>
                <label for="username">Username</label>
            </div>
            <div class="input-field">
                <input type="password" id="password" name="password" required>
                <label for="password">Password</label>
                <span class="toggle-password" onclick="togglePasswordVisibility()">👁️</span>
            </div>
            <button type="submit">LOGIN</button>
        </form>
        <div class="register">
            <p>Don't have an account? <a href="phps/user.php">Sign Up</a></p>
            <p>login as mechanic <a href="phps/mechanic_login.php">login Up</a></p>
        </div>
    </div>

    <script>
        // Sticky Navbar on Scroll
        window.addEventListener('scroll', function () {
            const nav = document.querySelector('header');
            nav.classList.toggle('sticky', window.scrollY > 0);
        });

        // Toggle Mobile Menu
        function toggleMenu() {
            const navLinks = document.querySelector('.nav-links');
            navLinks.classList.toggle('active');
        }

        // Toggle Password Visibility
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById("password");
            const togglePassword = document.querySelector(".toggle-password");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                togglePassword.textContent = "🙈"; // Change icon to "eye-off"
            } else {
                passwordInput.type = "password";
                togglePassword.textContent = "👁️"; // Change icon to "eye"
            }
        }

        // Validate Form
        function validateForm() {
            const role = document.getElementById("role").value;
            const username = document.getElementById("username").value;
            const password = document.getElementById("password").value;
            const errorMessage = document.getElementById("error-message");
            const form = document.getElementById("login-form");

            if (role === "user") {
                form.action = "phps/login_user.php";
            } else if (role === "shop") {
                form.action = "phps/login_shop.php";
            } else if (role === "admin") {
                form.action = "phps/login_admin.php";
            } else {
                alert("Invalid role selected.");
                return false;
            }

            errorMessage.textContent = "";

            if (!role) {
                errorMessage.textContent = "Please select a role.";
                return false;
            }

            if (!username) {
                errorMessage.textContent = "Username cannot be empty!";
                return false;
            } else if (username.length < 5) {
                errorMessage.textContent = "Username must be at least 5 characters long!";
                return false;
            }

            if (!password) {
                errorMessage.textContent = "Password cannot be empty!";
                return false;
            } else if (password.length < 8) {
                errorMessage.textContent = "Password must be at least 8 characters long!";
                return false;
            } else if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(password)) {
                errorMessage.textContent = "Password must contain uppercase, lowercase, number, and symbol!";
                return false;
            }

            return true;
        }
    </script>
</body>

</html>
