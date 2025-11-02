<?php
session_start();

// Check if user is not logged in, redirect to login page
if (!isset($_SESSION['username'])) {
    header('Location: login.html');
    exit();
}

// Check if RecipeID is provided in the URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: viewrecipes.php');
    exit();
}

$recipe_id = $_GET['id'];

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

// Fetch recipe details
$sql = "SELECT * FROM Recipes WHERE RecipeOwnerId = $recipeOwnerId";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $recipe_name = htmlspecialchars($row['RecipeName']);
    $category = $row['Category'];
    $ingredients = htmlspecialchars($row['Ingredients']);
    $steps = htmlspecialchars($row['Steps']);
    $recipe_owner = $row['RecipeOwner']; // Assuming you have a field for RecipeOwner
    $recipe_image = $row['RecipeImage']; // Assuming you handle image display
} else {
    // Recipe not found
    header('Location: viewrecipes.php');
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Recipe</title>
    <link rel="stylesheet" href="recipe.css">
    <style>
        /* Additional styles specific to viewrecipe.php */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .recipe-details {
            margin-bottom: 20px;
        }

        .recipe-details img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }

        .button {
            text-decoration: none;
            padding: 8px 16px;
            background-color: #333;
            color: #fff;
            border-radius: 4px;
        }

        .button:hover {
            background-color: #555;
        }

        footer {
            text-align: center;
            margin-top: 20px;
            padding: 10px 0;
            background-color: #333;
            color: #fff;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <img id="logo" src="Pictures/cookinghub logo.png" alt="Logo" class="logo">
            <h1>Cooking Hub</h1>
            <nav class="navbar">
                <ul>
                    <li><a href="allrecipes.php" class="button">All Recipes</a></li>
                    <li><a href="#Search" class="button">Search</a></li>
                    <li><a href="#store" class="button">Store</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2>Recipe Details</h2>
        <div class="recipe-details">
            <h3><?php echo $recipe_name; ?></h3>
            <?php if (!empty($recipe_image)): ?>
                <img src="uploads/<?php echo $recipe_image; ?>" alt="<?php echo $recipe_name; ?>">
            <?php endif; ?>
            <p><strong>Category:</strong> <?php echo $category; ?></p>
            <p><strong>Ingredients:</strong></p>
            <p><?php echo nl2br($ingredients); ?></p>
            <p><strong>Steps:</strong></p>
            <p><?php echo nl2br($steps); ?></p>
            <p><strong>Recipe Owner:</strong> <?php echo $recipe_owner; ?></p>

            <?php if ($_SESSION['username'] === $recipe_owner): ?>
                <a href="editrecipe.php?id=<?php echo $recipe_id; ?>" class="button">Edit Recipe</a>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Cooking Hub. All rights reserved.</p>
    </footer>
</body>
</html>
