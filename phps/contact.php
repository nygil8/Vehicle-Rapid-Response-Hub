<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <style>
        body {
            background-color: #121212;
            color: #ffffff;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .container {
            width: 100%;
            max-width: 600px;
            padding: 20px;
            background-color: #1e1e1e;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            border-radius: 10px;
            margin-top: 50px;
        }

        .contact_text {
            text-align: center;
            margin-bottom: 20px;
            color: white;
        }

        .mail_section input,
        .mail_section textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: none;
            border-radius: 5px;
            background-color: #333333;
            color: #ffffff;
        }

        .mail_section textarea {
            resize: none;
        }

        .send_bt {
            text-align: center;
        }

        .send_bt input[type="submit"] {
            padding: 10px 20px;
            background-color: #6200ea;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .send_bt input[type="submit"]:hover {
            background-color: #3700b3;
        }
    </style>
</head>
<body>

    <header style="width:100%;">
        <!-- Include navigation if needed -->
        <!-- <?php include('nav.php'); ?> -->
    </header>

    <div class="container">
        <h1 class="contact_text">CONTACT US</h1>
        <form method="POST" action="">
            <div class="mail_section">
                <input type="text" class="email-bt" placeholder="Name" name="name" id="name" required>
                <input type="email" class="email-bt" placeholder="Email" name="email" id="email" required>
                <input type="text" class="email-bt" placeholder="Phone Number" name="phone" id="phone" required>
                <textarea class="massage-bt" placeholder="Message" rows="5" id="message" name="message" required></textarea>
                <div class="send_bt">
                    <input type="submit" value="SEND">
                </div>
            </div>
        </form>

        <?php
        // Database connection
        $conn = new mysqli("localhost", "root", "", "vrrh");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Check if the form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Retrieve form data
            $name = $conn->real_escape_string($_POST['name']);
            $email = $conn->real_escape_string($_POST['email']);
            $phone = $conn->real_escape_string($_POST['phone']);
            $message = $conn->real_escape_string($_POST['message']);
            $subject = "Inquiry from " . $name;
            $created_at = date('Y-m-d H:i:s');
            
            // Insert the inquiry into the 'inquiries' table
            $sql = "INSERT INTO inquiries (user_id, subject, inquiry_text, status, created_at) VALUES ((SELECT user_id FROM users WHERE email = '$email'), ?, ?, 'open', ?)";
            
            // Prepare and execute the statement
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $subject, $message, $created_at);

            if ($stmt->execute()) {
                echo "<p style='color: lightgreen; text-align: center;'>Inquiry submitted successfully.</p>";
            } else {
                echo "<p style='color: red; text-align: center;'>Error: " . $stmt->error . "</p>";
            }

            // Close the statement and connection
            $stmt->close();
            $conn->close();
        }
        ?>

    </div>

</body>
</html>
