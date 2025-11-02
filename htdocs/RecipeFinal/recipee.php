<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Submission and Search</title>
    <link rel="stylesheet" href="recipe.css">
</head>
<body>
    <div class="form-container">
        <h2>Upload Your Recipe</h2>
        <form action="recipe.php" method="POST" enctype="multipart/form-data">
            <!-- Recipe Name -->
            <label for="name">Recipe Name:</label>
            <input type="text" id="name" name="name" required><br><br>

            <!-- Ingredients -->
            <label for="ingredients">Ingredients:</label>
            <textarea id="ingredients" name="ingredients" rows="4" required></textarea><br><br>

            <!-- Steps -->
            <label for="steps">Steps:</label><br>
            <textarea id="steps" name="steps" rows="4" required></textarea><br><br>

            <!-- Recipe Image -->
            <label for="recipeImage">Upload Recipe Image:</label>
            <input type="file" id="recipeImage" name="recipeImage" accept="image/*"><br><br>

            <!-- Category -->
            <label for="category">Category:</label>
            <select id="category" name="category" required>
                <option value="Appetizer">Appetizer</option>
                <option value="Main Course">Main Course</option>
                <option value="Dessert">Dessert</option>
                <option value="Snack">Snack</option>
                <option value="Drink">Drink</option>
            </select><br><br>

            <!-- Submit Button -->
            <input type="submit" value="Submit Recipe">
        </form>
    </div>

    <div id="Search" class="search-container">
        <h2>Search for Recipes</h2>
        <form>
            <!-- Search Query -->
            <label for="search_query">Search by Recipe Name:</label>
            <input type="text" id="search_query" name="search_query" required><br><br>

            <input type="submit" value="Search">
        </form>
    </div>

    <footer>
        <p>&copy; 2024 Cooking Hub. All rights reserved.</p>
    </footer>
</body>
</html>
