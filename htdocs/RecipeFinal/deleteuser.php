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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    $sql = "DELETE FROM Users WHERE ID = $id";

    if ($conn->query($sql) === TRUE) {
        header('Location: displayusers.php');
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

$conn->close();
?>
