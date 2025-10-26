<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: #121212;
            /* Dark background color */
            color: #e0e0e0;
            /* Light text color for readability */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .registration-container {
            background: #1e1e1e;
            padding: 40px 70px 40px 50px;

            border-radius: 12px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
            /* Subtle shadow for depth */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeInUp 0.5s ease-in-out;
        }
            @keyframes fadeInUp {
                0% {
                    opacity: 0;
                    transform: translateY(20px);
                }

                100% {
                    opacity: 1;
                    transform: translateY(0);

                }
            }
        

        .registration-container:hover {
            transform: translateY(-5px);
            /* Slightly lifts the container on hover */
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.7);
            /* Enhanced shadow on hover */
        }

        .registration-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #ffffff;
            font-size: 24px;
            animation: fadeInDown 0.5s ease-in-out;
        }

        @keyframes fadeInDown {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .registration-container label {
            display: block;
            margin-bottom: 5px;
            color: #e0e0e0;
        }

        .registration-container input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: none;
            border-radius: 8px;
            background: #333;

            color: #e0e0e0;
            outline: none;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;

        }

        .registration-container input:focus {
            background: #444;

            box-shadow: 0 0 8px rgba(0, 123, 255, 0.6);

        }

        .registration-container button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            /* Button color */
            color: #ffffff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            /* Button hover effects */
        }

        .registration-container button:hover {
            background-color: #0056b3;
            /* Darker blue on hover */
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.5);
            /* Shadow on hover */
        }

        .error {
            color: #ff4d4d;
            margin-bottom: 10px;
            text-align: center;
            background-color: #2a0000;
            padding: 10px;
            border-radius: 8px;
            display: none;
            /* Hidden by default */
            transition: all 0.3s ease;
            /* Smooth transition for showing error */
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .form-row>div {
            flex: 1 1 calc(50% - 20px);
            min-width: 250px;
        }
    </style>
</head>

<body>
    <div class="registration-container">
        <h2>USER Register</h2>
        <div id="error-message" class="error"></div>
        <form id="registration-form" onsubmit="return validateForm()" action="user_reg.php" method="POST">
            <div class="form-row">
                <div>

                    <input type="text" id="username" name="username" placeholder="Username:" required>
                </div>
                <div>

                    <input type="password" id="password" name="password" placeholder="Password:" required>
                </div>
            </div>
            <div class="form-row">
                <div>

                    <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm Password:" required>
                </div>
                <div>

                    <input type="email" id="email" name="email" placeholder="Email:" required>
                </div>
            </div>
            <div>

                    <input type="text" id="country" name="country" placeholder="country:" required>
</div>
            <div class="form-row">
                <div>

                    <input type="tel" id="mobile" name="mobile" placeholder="Mobile No:" required pattern="[0-9]{10}">
                </div>
            </div>
            <button type="submit">Register</button>
        </form>
    </div>

    <script>
        function validateForm() {
            const username = document.getElementById("username").value;
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirm-password").value;
            const email = document.getElementById("email").value;
            const mobile = document.getElementById("mobile").value;
            const errorMessage = document.getElementById("error-message");

            errorMessage.style.display = "none"; // Hide error message by default

            if (username === "") {
                displayError("Username cannot be empty!");
                return false;
            }

            if (username.length < 5) {
                displayError("Username must be at least 5 characters long!");
                return false;
            }

            if (password === "") {
                displayError("Password cannot be empty!");
                return false;
            }

            if (password.length < 8) {
                displayError("Password must be at least 8 characters long!");
                return false;
            }

            const pass = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
            if (!pass.test(password)) {
                displayError("Password must contain uppercase, lowercase, number, and symbol!");
                return false;
            }

            if (confirmPassword !== password) {
                displayError("Passwords do not match!");
                return false;
            }

            const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            if (!emailPattern.test(email)) {
                displayError("Invalid email format!");
                return false;
            }

            if (!/^[0-9]{10}$/.test(mobile)) {
                displayError("Mobile number must be a 10-digit number!");
                return false;
            }

            return true;
        }

        function displayError(message) {
            const errorMessage = document.getElementById("error-message");
            errorMessage.textContent = message;
            errorMessage.style.display = "block"; // Show error message
        }
    </script>
</body>

</html>