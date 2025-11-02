<?php
require 'functions.php';
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $otp = $_POST['otp'];

    // Check OTP validity
    $stmt = $conn->prepare("SELECT otp_code, otp_expiry FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($user['otp_code'] === $otp && strtotime($user['otp_expiry']) > time()) {
            // OTP is valid
            $stmt = $conn->prepare("UPDATE users SET verified = 1, otp_code = NULL, otp_expiry = NULL WHERE email = ?");
            $stmt->bind_param('s', $email);
            $stmt->execute();

            echo "OTP verified successfully!";
        } else {
            echo "Invalid or expired OTP.";
        }
    } else {
        echo "Email not found.";
    }
}
?>

<form method="POST" action="verify_otp.php">
    <label for="email">Email:</label>
    <input type="email" name="email" id="email" required>
    
    <label for="otp">Enter OTP:</label>
    <input type="text" name="otp" id="otp" required>
    
    <button type="submit">Verify OTP</button>
</form>
