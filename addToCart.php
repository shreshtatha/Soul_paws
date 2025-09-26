<?php
// Establish database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "workshop";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve product details from form
$productName = $_POST['productName'];
$price = $_POST['price'];

// Prepare SQL statement to insert product into cart table
$sql = "INSERT INTO cart (productName, price) VALUES ('$productName', '$price')";

if ($conn->query($sql) === TRUE) {
    // Redirect to cart page
    header("Location: view.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>