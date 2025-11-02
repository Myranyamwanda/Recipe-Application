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

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Determine form type
    $form_type = $_POST['form_type'];

    if ($form_type === 'category') {
        $category = $_POST['category'];

        // Insert category data
        $sql = "INSERT INTO category (CATEGORY) VALUES ('$category')";
        if ($conn->query($sql) === TRUE) {
            echo "New category added successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

// Close connection
$conn->close();
?>

