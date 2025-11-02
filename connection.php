<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "recipe_connection";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully<br>";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['form_type'])) {
        $form_type = $_POST['form_type'];

        if ($form_type === 'signup') {
            if (isset($_POST['name'], $_POST['email'], $_POST['password'], $_FILES['Image'], $_POST['user_type'])) {
                $name = $_POST['name'];
                $email = $_POST['email'];
                $password = $_POST['password'];
                $user_type = $_POST['user_type'];

                $image = $_FILES['Image']['name'];
                $tmp_name = $_FILES['Image']['tmp_name'];
                $upload_dir = 'uploads/';
                move_uploaded_file($tmp_name, $upload_dir . $image);

                // Insert user data with image path
                $sql = "INSERT INTO Users (USERNAME, EMAIL, PASSWORD, IMAGE, USER_TYPE) VALUES ('$name', '$email', '$password', '$image', '$user_type')";
                if ($conn->query($sql) === TRUE) {
                    echo "New record created successfully";
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            } else {
                echo "All fields are required for signup";
            }
        } elseif ($form_type === 'login') {
            if (isset($_POST['email'], $_POST['password'])) {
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
            } else {
                echo "Email and password are required for login";
            }
        }
    } else {
        echo "Form type is not set";
    }
}

// Close connection
$conn->close();
?>
