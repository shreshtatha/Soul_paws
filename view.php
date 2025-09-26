<?php
// Establish database connection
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

// Retrieve cart items from the database
$sql = "SELECT * FROM cart";
$result = $conn->query($sql);

// Handle product deletion
if(isset($_POST['delete_product'])) {
  $product_id = $_POST['product_id']; // assuming 'product_id' is the name of the hidden input field
  $delete_sql = "DELETE FROM cart WHERE id = $product_id";
  if ($conn->query($delete_sql) === TRUE) {
      echo "Product deleted successfully";
      // Refresh page after deletion
      echo "<meta http-equiv='refresh' content='0'>";
  } else {
      echo "Error deleting product: " . $conn->error;
  }
}


$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="add.css" rel="stylesheet" type="text/css"  media="all" />
    <title>Dog buying project2</title>
</head>
<body>
    <header>
        <div class="header-content">
            <a href="index.html"><img src="logo.png" title="logo"  height="20%" width="20%"/></a>
            <nav>
                <ul>
                    <li><a href="#sHome">Home</a></li>
                    <li><a href="#about">About us</a></li>
                    <li><a href="#Info">Info</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="#Reg No">Reg Now</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <body>

    <h1  style="margin-top: 70px;">Shopping Cart</h1>
    <ul class="shop">
    <?php
// Display cart items
if ($result->num_rows > 0) {
    echo "<table border='2px solid rgb(255, 179, 0);'><tr><th>Product Name</th><th>Price</th><th>Action</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>". $row["productName"] . "</td>";
        echo "<td> - ₹" . $row["price"] . "</td>";
        echo "<td>";
        echo "<form method='post'>";
        echo "<input type='hidden' name='product_id' value='". $row["id"] ."'>";
        echo "<button type='submit' name='delete_product'>Delete</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }
    echo "</table><br><br>";
} else {
    echo "0 results";
}
?>
    <footer>
        <div class="footer-content">
          <div class="footer-section">
       
          </div>
          <div class="footer-section">
            <h3>Contact Information</h3>
            <p>Email: puppysbuying@gmail.com</p>
            <p>Phone: +919606612488</p>
            <p>Address:  swahas belthangady, D.K</p>
          </div>
          <div class="footer-section">
            <h3>Follow Us</h3>
            <ul>
              <li><a href="#">Facebook</a></li>
              <li><a href="#">Twitter</a></li>
              <li><a href="#">Instagram</a></li>
            </ul>
          </div>
        </div>
        <div class="footer-bottom">
          <p>&copy; 2024 Your Company</p>
        </div>
      </footer>
    </body>
    </html>