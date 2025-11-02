<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start(); // Start session to access session variables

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
        // Handle signup form data
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $user_type = $_POST['user_type'];

        $image = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $upload_dir = 'uploads/';
        
        // Ensure the uploads directory exists and is writable
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($tmp_name, $upload_dir . $image)) {
            echo "File uploaded successfully.<br>";
        } else {
            echo "Error uploading file.<br>";
        }

        $sql = "INSERT INTO Users (USERNAME, EMAIL, PASSWORD, IMAGE, USER_TYPE) VALUES ('$name', '$email', '$password', '$image', '$user_type')";
        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully<br>";
            $_SESSION['username'] = $name;
            $_SESSION['user_type'] = $user_type;
            $_SESSION['profile_image'] = $upload_dir . $image;

            // Redirect to index.php after signup
            header('Location: index.php');
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } elseif ($form_type === 'login') {
        // Handle login form data
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "SELECT USERNAME, PASSWORD, USER_TYPE, IMAGE FROM Users WHERE EMAIL = '$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ($password === $row['PASSWORD']) {
                $_SESSION['username'] = $row['USERNAME'];
                $_SESSION['user_type'] = $row['USER_TYPE'];
                $_SESSION['profile_image'] = $upload_dir . $row['IMAGE'];

                // Redirect to index.php after login
                header('Location: index.php');
                exit();
            } else {
                echo "Invalid email or password<br>";
            }
        } else {
            echo "Invalid email or password<br>";
        }
    }
}

$conn->close();
?>
