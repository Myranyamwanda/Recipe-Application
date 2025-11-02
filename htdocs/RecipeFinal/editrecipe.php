<?php
include("header.php");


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


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $recipeId = $_POST['recipeId'];
    $recipeName = $_POST['recipeName'];
    $ingredients = $_POST['ingredients'];
    $steps = $_POST['steps'];
    $category = $_POST['category'];

    $sql_update = "UPDATE Recipes SET RecipeName=?, Ingredients=?, Steps=?, Category=? WHERE id=?";

    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("ssssi", $recipeName, $ingredients, $steps, $category, $recipeId);

    if ($stmt->execute()) {
     
        header('Location: viewrecipes.php');
        exit();
    } else {
        echo '<div class="alert alert-danger" role="alert">Error updating recipe: ' . $stmt->error . '</div>';
    }
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $recipeId = $_POST['recipeId'];

    
    $sql_delete = "DELETE FROM Recipes WHERE id=?";
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param("i", $recipeId);

    if ($stmt->execute()) {
    
        header('Location: viewrecipes.php');
        exit();
    } else {
        echo '<div class="alert alert-danger" role="alert">Error deleting recipe: ' . $stmt->error . '</div>';
    }
    $stmt->close();
}


if (isset($_GET['id'])) {
    $recipeId = $_GET['id'];

   
    $sql_recipe = "SELECT * FROM Recipes WHERE id=?";
    $stmt = $conn->prepare($sql_recipe);
    $stmt->bind_param("i", $recipeId);
    $stmt->execute();
    $result_recipe = $stmt->get_result();

    if ($result_recipe->num_rows === 0) {
        echo '<div class="alert alert-warning" role="alert">Recipe not found or invalid recipe ID.</div>';
    } else {
        $row_recipe = $result_recipe->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Edit Recipe</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: papayawhip;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: papayawhip;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            resize: vertical;
        }

        textarea {
            height: 150px; /* Adjust height as needed */
        }

        .btn {
            background-color: black;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: grey;
        }

        .btn-delete {
            background-color: red;
        }

        .btn-delete:hover {
            background-color: darkred;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Recipe</h1>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="recipe-form">
            <input type="hidden" name="recipeId" value="<?php echo $row_recipe['id']; ?>">
            <div class="form-group">
                <label for="recipeName">Recipe Name:</label><br>
                <input type="text" id="recipeName" name="recipeName" value="<?php echo htmlspecialchars($row_recipe['RecipeName']); ?>" class="form-control">
            </div>
            <div class="form-group">
                <label for="ingredients">Ingredients:</label><br>
                <textarea id="ingredients" name="ingredients" class="form-control"><?php echo htmlspecialchars($row_recipe['Ingredients']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="steps">Steps:</label><br>
                <textarea id="steps" name="steps" class="form-control"><?php echo htmlspecialchars($row_recipe['Steps']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="category">Category:</label><br>
                <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($row_recipe['Category']); ?>" class="form-control">
            </div>
            <input type="submit" name="update" value="Update Recipe" class="btn btn-primary">
            <input type="submit" name="delete" value="Delete Recipe" class="btn btn-delete">
        </form>
    </div>
</body>
</html>

<?php
    }
    $stmt->close();
}

$conn->close();
?>

