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
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "UPDATE Users SET USERNAME='$username', EMAIL='$email', PASSWORD='$password' WHERE ID=$id";

    if ($conn->query($sql) === TRUE) {
        header('Location: display_users.php');
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// Fetch user details if ID is provided via GET
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM Users WHERE ID = $id";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();
} else {
    // Handle case where no ID is provided
    echo "User ID not provided";
    exit; // Exit script if no ID is provided
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>
    <header>
        <div class="header-container">
            <img id="image" src="Pictures/cookinghub_logo.png" alt="Logo" class="logo">
            <nav class="navbar">
                <ul>
                    <li><a href="#All_recipes" class="button">All recipes</a></li>
                    <li><a href="recipe.html#Search" class="button">Search</a></li>
                    <li><a href="recipe.html" class="button">Upload recipe</a></li>
                    <li><a href="category.html" class="button">Add Category</a></li>
                    <li><a href="login.html" class="button">Log In</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <div class="main">
        <h1>Edit User</h1>
        <form action="edit_user.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $user['ID']; ?>">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['USERNAME']); ?>" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['EMAIL']); ?>" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($user['PASSWORD']); ?>" required>
            <button type="submit" class="button">Update</button>
        </form>
    </div>
    <footer>
        <p>&copy; 2024 Cooking Hub. All rights reserved</p>
    </footer>
</body>
</html>

