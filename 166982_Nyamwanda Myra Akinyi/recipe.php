<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "recipe_database";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $owner = $_POST['owner'];
    $ingredients = $_POST['ingredients'];
    $category = $_POST['category'];

    // Handle file upload
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $upload_dir = 'uploads/'; // Directory where the files will be uploaded
    move_uploaded_file($tmp_name, $upload_dir . $image);

    // Insert recipe data into the database
    $sql = "INSERT INTO details (name, owner, ingredients, image, category) 
            VALUES ('$name', '$owner', '$ingredients', '$image', '$category')";

    if ($conn->query($sql) === TRUE) {
        echo "New recipe created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>

