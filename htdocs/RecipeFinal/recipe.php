<?php
session_start();

// Check if user is not logged in, redirect to login page
if (!isset($_SESSION['username'])) {
    header('Location: login.html');
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "recipe_connection";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipeName = $_POST['name'];
    $ingredients = $_POST['ingredients'];
    $steps = $_POST['steps'];
    $category = $_POST['category'];
    $recipeImage = $_FILES['recipeImage']['name'];
    $tmp_name = $_FILES['recipeImage']['tmp_name'];
    $upload_dir = 'uploads/';
    
  
    move_uploaded_file($tmp_name, $upload_dir . $recipeImage);

    
    $username = $_SESSION['username'];
    $sql_user = "SELECT ID FROM Users WHERE USERNAME = '$username'";
    $result_user = $conn->query($sql_user);

    if ($result_user && $result_user->num_rows > 0) {
        $row_user = $result_user->fetch_assoc();
        $recipeOwnerId = $row_user['ID'];

        // Insert into database
        $sql = "INSERT INTO Recipes (RecipeName, RecipeImage, Ingredients, Steps, Category, RecipeOwnerId) 
                VALUES ('$recipeName', '$recipeImage', '$ingredients', '$steps', '$category', '$recipeOwnerId')";

        if ($conn->query($sql) === TRUE) {
            // Recipe added successfully, redirect to view recipes
            header('Location: viewrecipes.php');
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Error: User not found.";
    }
}

$conn->close();
?>
