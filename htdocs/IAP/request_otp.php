<?php
require 'functions.php';
require 'db_connection.php'; // File with database connection setup

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $otp = generateOTP();
    $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    // Store OTP in the database
    $stmt = $conn->prepare("UPDATE users SET otp_code = ?, otp_expiry = ?, verified = 0 WHERE email = ?");
    $stmt->bind_param('sss', $otp, $expiry, $email);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        // If the email doesn't exist, insert a new record
        $stmt = $conn->prepare("INSERT INTO users (email, otp_code, otp_expiry) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $email, $otp, $expiry);
        $stmt->execute();
    }

    // Send OTP to the user's email
    if (sendOTP($email, $otp)) {
        echo "OTP has been sent to your email!";
    } else {
        echo "Failed to send OTP. Please try again.";
    }
}
?>

<form method="POST" action="request_otp.php">
    <label for="email">Enter your email:</label>
    <input type="email" name="email" id="email" required>
    <button type="submit">Send OTP</button>
</form>
