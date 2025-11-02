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


$limit = 10;
if (isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 1;
}
$start = ($page - 1) * $limit;

// Fetch user data
$sql = "SELECT ID, USERNAME, EMAIL, IMAGE FROM Users LIMIT $start, $limit";
$result = $conn->query($sql);

$sql_total = "SELECT COUNT(ID) FROM Users";
$total_result = $conn->query($sql_total);
$total_rows = $total_result->fetch_array()[0];
$total_pages = ceil($total_rows / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Users</title>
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
        <h1>Registered Users</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['ID']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['USERNAME']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['EMAIL']) . "</td>";
                        echo "<td><img src='uploads/" . htmlspecialchars($row['IMAGE']) . "' alt='User Image' class='user-image'></td>";
                        echo "<td><a href='edituser.php?id=" . $row['ID'] . "' class='button'>Edit</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No users found</td></tr>";
                }
                ?>
            </tbody>
        </table>
        
        <div class="pagination">
            <?php
            for ($i = 1; $i <= $total_pages; $i++) {
                echo "<a href='displayusers.php?page=" . $i . "' class='button'>" . $i . "</a> ";
            }
            ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Cooking Hub. All rights reserved</p>
    </footer>
</body>
</html>

<?php
$conn->close();
?>

