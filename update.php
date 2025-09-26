<?php
// Establish database connection (replace with your database credentials)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "workshop";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $productName = $_POST["productName"];
    $price = $_POST["price"];

    // Prepare and execute SQL query to update row in the database
    $sql = "UPDATE cart SET price = '$price' WHERE productName = '$productName'";

    if ($conn->query($sql) === TRUE) {
        echo "Row updated successfully";
    } else {
        echo "Error updating row: " . $conn->error;
    }
}

// Close database connection
$conn->close();
?>
