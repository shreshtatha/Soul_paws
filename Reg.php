<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="Reg.css" rel="stylesheet" type="text/css"  media="all" />
    <style>
        body {
            background-image: url('dogs2.jpg'); /* Replace 'background-image.jpg' with the path to your image */
            background-size: cover;
            background-position: center;
            /* You can also add more styles here, like background-repeat, etc. */
        }
        form label {
            color: black; /* Set label text color to black */
            font-weight:bold;
        }

        /* Add this CSS code to your existing <style> tag or CSS file */
input[type="submit"] {
    background-color: black; /* Set background color to black */
    color: white; /* Set text color to white */
    padding: 10px 20px; /* Add padding for better appearance */
    border: none; /* Remove default button border */
    border-radius: 5px; /* Add border radius for rounded corners */
    cursor: pointer; /* Change cursor to pointer on hover */
}

input[type="submit"]:hover {
    background-color: #333; /* Darken button color on hover */
}

    </style>
    <title>Document</title>
</head>
<body>
<header>
        <div class="header-content">
            <a href="index.html"><img src="logo.png" title="logo"  height="20%" width="20%"/></a>
            <nav>
                <ul>
                    <li><a href="project2.php">Home</a></li>
                    <li><a href="project2.php">About us</a></li>
                    <li><a href="project2.php">Info</a></li>
                    <li><a href="project2.php">Contact</a></li>
                    <li><a href="#Reg No">Reg Now</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <br>
    <br>
    <br>
    <form action="loginpage.php" method="post">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>

    <label for="phone">Phone Number:</label>
    <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" required>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>

    <label for="confirm_password">Confirm Password:</label>
    <input type="password" id="confirm_password" name="confirm_password" required>

    <input type="submit" value="Register">
</form>
</body>
</html>