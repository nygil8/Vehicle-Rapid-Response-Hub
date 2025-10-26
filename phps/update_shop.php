<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'D:\one_piece\xampp\htdocs\vr hub\PHPMailer-master\src\Exception.php';
require 'D:\one_piece\xampp\htdocs\vr hub\PHPMailer-master\src\PHPMailer.php';
require 'D:\one_piece\xampp\htdocs\vr hub\PHPMailer-master\src\SMTP.php';

$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the required data is set
if (isset($_POST['shop_id']) && isset($_POST['status'])) {
    $shop_id = $_POST['shop_id'];
    $status = $_POST['status'];

    // Update the status in the database
    $sql = "UPDATE shopowners SET registration_status = ? WHERE shop_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $shop_id);
    
    if ($stmt->execute()) {
        // Send email if the shop is approved
        if ($status === 'Approved') {
            // Fetch the shop's email
            $sql_email = "SELECT email FROM shopowners WHERE shop_id = ?";
            $stmt_email = $conn->prepare($sql_email);
            $stmt_email->bind_param("i", $shop_id);
            $stmt_email->execute();
            $result_email = $stmt_email->get_result();
            $shop = $result_email->fetch_assoc();
            
            if ($shop) {
                $to = $shop['email'];
                $subject = "Shop Registration Approved";
                $message = "Dear Shop Owner,\n\nYour shop registration has been approved. Welcome to our platform!\n\nBest Regards,\nAdmin Team";

                // Create a new PHPMailer instance
                $mail = new PHPMailer(true);
                try {
                    //Server settings
                    $mail->isSMTP();                                          // Send using SMTP
                    $mail->Host       = 'smtp.gmail.com';                 // Set the SMTP server to send through (replace with your SMTP server)
                    $mail->SMTPAuth   = true;                               // Enable SMTP authentication
                    $mail->Username   = 'vrrhub@gmail.com';           // SMTP username
                    $mail->Password   = 'your';                    // SMTP password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;    // Enable TLS encryption
                    $mail->Port       = 587;                                // TCP port to connect to

                    //Recipients
                    $mail->setFrom('admin@example.com', 'Admin Team');      // Sender's email
                    $mail->addAddress($to);                                 // Add a recipient

                    // Content
                    $mail->isHTML(true);                                    // Set email format to HTML
                    $mail->Subject = $subject;
                    $mail->Body    = nl2br($message);                       // Convert new lines to HTML <br>

                    $mail->send();
                    echo "Shop approved and email sent.";
                } catch (Exception $e) {
                    echo "Shop approved but email could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
            }
        } else {
            echo "Shop status updated to " . $status . ".";
        }
    } else {
        echo "Error updating status: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>
