<?php
session_start();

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

// Fetch recipes from the database
$sql = "SELECT * FROM Recipes";
$result = $conn->query($sql);

// Check if query was successful
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Recipes - Cooking Hub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: papayawhip;
            margin: 0;
            padding: 0;
        }
        .header-container {
            background-color: papayawhip;
            color: #fff;
            padding: 10px 0;
            height: 100px;
        }
        .logo {
            height: 80px;
        }
        .navbar ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }
        .navbar ul li {
            float: left;
        }
        .navbar ul li a {
            display: block;
            color: #fff;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }
        .navbar ul li a:hover {
            background-color: #575757;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px 0;
        }
        .recipes h2 {
            text-align: center;
            color: #333;
        }
        .recipe-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .recipe-item {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        .recipe-item:hover {
            transform: translateY(-10px);
        }
        .recipe-item h3 {
            margin-top: 0;
            color: #333;
        }
        .recipe-item img {
            max-width: 100%;
            border-radius: 8px;
        }
        .recipe-item p {
            margin: 10px 0;
            color: #555;
        }
        .recipe-item strong {
            color: #333;
        }
        footer {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 10px 0;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
<header>
    <div class="header-container">
        <div class="container">
            <img id="image" src="Pictures/cookinghub logo.png" alt="Logo" class="logo">
            <nav class="navbar">
                <ul>
                    <li><a href="index.php" class="button">Home</a></li>
                    <li><a href="recipee.php#Search" class="button">Search</a></li>
                    <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'Recipe Owner'): ?>
                        <li><a href="recipee.php" class="button">Upload Recipe</a></li>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'Administrator'): ?>
                        <li><a href="displayusers.php" class="button">View Users</a></li>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['username'])): ?>
                        <li><a href="logout.php" class="button">Logout</a></li>
                        <li><a href="#" class="button">Welcome, <?php echo $_SESSION['username']; ?></a></li>
                    <?php else: ?>
                        <li><a href="login.html" class="button">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </div>
</header>

<section class="recipes" id="all-recipes">
    <div class="container">
        <h2>All Recipes</h2>
        <?php if ($result->num_rows > 0): ?>
            <div class="recipe-list">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="recipe-item">
                        <h3><?php echo htmlspecialchars($row['RecipeName']); ?></h3>
                        <img src="uploads/<?php echo htmlspecialchars($row['RecipeImage']); ?>" alt="<?php echo htmlspecialchars($row['RecipeName']); ?>">
                        <p><strong>Ingredients:</strong> <?php echo nl2br(htmlspecialchars($row['Ingredients'])); ?></p>
                        <p><strong>Steps:</strong> <?php echo nl2br(htmlspecialchars($row['Steps'])); ?></p>
                        <p><strong>Category:</strong> <?php echo htmlspecialchars($row['Category']); ?></p>
                        <p><strong>Recipe Owner:</strong> <?php echo htmlspecialchars($row['RecipeOwnerId']); ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>No recipes found.</p>
        <?php endif; ?>
    </div>
</section>

<footer>
    <p>&copy; 2024 Cooking Hub. All rights reserved</p>
</footer>

</body>
</html>

<?php $conn->close(); ?>

