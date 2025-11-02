<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-dark">
    <div class="container"> 
        <div class="row mt-5"> 
            <div class="col"> 
                <div class="card mt-5"> 
                    <div class="card-header"> 
                        <h2 class="display-6 text-center"> Fetch Data From Database in PHP</h2>
                    </div>
                    <div class="card-body"> 
                        <table class="table table-bordered text-center"> 
                            <tr class="bg-dark"> 
                                <td> User ID </td>
                                <td> First Name </td>
                                <td> Last Name </td>
                                <td> Email </td>
                            </tr>
<?php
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

$sql = "SELECT id, name, email FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row["id"]. "</td><td>" . $row["name"]. "</td><td>" . $row["email"]. "</td></tr>";
    }
} else {
    echo "<tr><td colspan='3'>0 results</td></tr>";
}
$conn->close();
?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>