<?php
include("header.php");

// Check if user is not logged in, redirect to login page
if (!isset($_SESSION['username'])) {
    header('Location: login.html');
    exit();
}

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

// Get logged-in user's ID from session
$username = $_SESSION['username'];
$sql_user = "SELECT ID FROM Users WHERE USERNAME = '$username'";
$result_user = $conn->query($sql_user);

if ($result_user && $result_user->num_rows > 0) {
    $row_user = $result_user->fetch_assoc();
    $recipeOwnerId = $row_user['ID'];

    // Select recipes from database for the logged-in user
    $sql_recipes = "SELECT * FROM Recipes WHERE RecipeOwnerId = '$recipeOwnerId'";
    $result_recipes = $conn->query($sql_recipes);

    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>View Recipes</title>
        <link rel="stylesheet" type="text/css" href="style.css">
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: papayawhip;
                margin: 0;
                padding: 20px;
            }

            .container {
                max-width: 500px;
                margin: auto;
            }

            .recipe {
                margin-bottom: 20px;
                padding: 20px;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                position: relative; /* Added for positioning edit and delete buttons */
            }

            .recipe h2 {
                margin-top: 0;
                font-size: 24px;
                color: #333;
            }

            .recipe img {
                max-width: 100%;
                height: auto;
                border-radius: 4px;
                margin-bottom: 10px;
            }

            .recipe p {
                margin-top: 0;
                line-height: 1.6;
            }

            .recipe .details {
                font-size: 14px;
                color: #666;
            }

            .recipe-options {
                position: absolute;
                top: 10px;
                right: 10px;
            }

            .recipe-options a {
                margin-left: 10px;
                color: #666;
                text-decoration: none;
            }

            footer {
                text-align: center;
                margin-top: 20px;
                padding: 10px 0;
                background: #333;
                color: #fff;
                position: fixed;
                bottom: 0;
                width: 100%;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Your Recipes</h1>

            <?php
            if ($result_recipes && $result_recipes->num_rows > 0) {
                while ($row_recipe = $result_recipes->fetch_assoc()) {
                    ?>
                    <div class="recipe">
                        <div class="recipe-options">
                            <a href="editrecipe.php?id=<?php echo $row_recipe['RecipeOwnerId']; ?>">Edit</a>
                            <a href="deleterecipe.php?id=<?php echo $row_recipe['RecipeOwnerId']; ?>">Delete</a>
                        </div>
                        <h2><?php echo $row_recipe['RecipeName']; ?></h2>
                        <?php if (!empty($row_recipe['RecipeImage'])): ?>
                            <img src="uploads/<?php echo $row_recipe['RecipeImage']; ?>" alt="<?php echo $row_recipe['RecipeName']; ?>">
                        <?php else: ?>
                            <p>No image available</p>
                        <?php endif; ?>
                        <p><strong>Ingredients:</strong><br><?php echo nl2br($row_recipe['Ingredients']); ?></p>
                        <p><strong>Steps:</strong><br><?php echo nl2br($row_recipe['Steps']); ?></p>
                        <p class="details"><strong>Category:</strong> <?php echo $row_recipe['Category']; ?></p>
                    </div>
                    <?php
                }
            } else {
                echo "<p>No recipes found.</p>";
            }
            ?>

        </div>

        <footer>
            <p>&copy; 2024 Cooking Hub. All rights reserved.</p>
        </footer>
    </body>
    </html>

    <?php
} else {
    echo "User not found.";
}

$conn->close();
?>
