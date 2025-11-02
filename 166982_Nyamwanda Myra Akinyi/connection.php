<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "recipe_connection";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully<br>";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $form_type = $_POST['form_type'];

    if ($form_type === 'signup') {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $image = $_FILES['Image']['name'];
        $tmp_name = $_FILES['Image']['tmp_name'];
        $upload_dir = 'uploads/';
        move_uploaded_file($tmp_name, $upload_dir . $image);

        if (isset($_FILES['Image'])) {
        
        } else {
        
            echo "No image uploaded";
        }
        
        $sql = "INSERT INTO Users (USERNAME, EMAIL, PASSWORD, IMAGE) VALUES ('$name', '$email', '$password', '$image')";
        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } elseif ($form_type === 'login') {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "SELECT PASSWORD FROM Users WHERE EMAIL = '$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ($password === $row['PASSWORD']) {
                echo "Login successful";
            } else {
                echo "Invalid email or password";
            }
        } else {
            echo "Invalid email or password";
        }
    }
}

$conn->close();
?>


