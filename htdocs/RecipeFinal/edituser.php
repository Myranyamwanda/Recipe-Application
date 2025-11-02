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
    $image = $_POST['image'];

    $sql = "UPDATE Users SET USERNAME=?, EMAIL=?, PASSWORD=?, IMAGE=? WHERE ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $username, $email, $password, $image, $id);

    if ($stmt->execute() === TRUE) {
        header('Location: displayusers.php');
    } else {
        echo "Error updating record: " . $stmt->error;
    }
}

// Fetch user details if ID is provided via GET
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM Users WHERE ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
} else {
    echo "User ID not provided";
    exit;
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
            <img id="image" src="Pictures/cookinghub logo.png" alt="Logo" class="logo">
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
        <form action="edituser.php" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['ID']); ?>">
            <table>
                <tr>
                    <th>Username:</th>
                    <td><input type="text" name="username" value="<?php echo htmlspecialchars($user['USERNAME']); ?>" required></td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td><input type="email" name="email" value="<?php echo htmlspecialchars($user['EMAIL']); ?>" required></td>
                </tr>
                <tr>
                    <th>Password:</th>
                    <td><input type="password" name="password" value="<?php echo htmlspecialchars($user['PASSWORD']); ?>" required></td>
                </tr>
                <tr>
                    <th>Image:</th>
                    <td>
                        <img src="uploads/<?php echo htmlspecialchars($user['IMAGE']); ?>" alt="User Image" class="user-image"><br>
                        <input type="text" name="image" value="<?php echo htmlspecialchars($user['IMAGE']); ?>" required>
                    </td>
                </tr>
            </table>
            <button type="submit" class="button">Update</button>
        </form>
    </div>
    <footer>
        <p>&copy; 2024 Cooking Hub. All rights reserved</p>
    </footer>
</body>
</html>
