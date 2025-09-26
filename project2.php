<?php
if(isset($_POST['add'])) {  
    // Redirect to a new page
    header("Location: add.php");
    exit();
}

if(isset($_POST['view'])) {  
    // Redirect to a new page
    header("Location: view.php");
    exit();
}


if(isset($_POST['delete'])) {  
    // Redirect to a new page
    header("Location: delete.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="project2.css" rel="stylesheet" type="text/css"  media="all" />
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
                    <li><a href="Reg.php">Reg Now</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <section id="hero">
        <!--<div class="hero-content">
            <h2>Welcome to Our Puppys Business</h2>
            <p>Your one-stop solution for all your needs.</p>
            <a href="#contact" class="hero-button">Get in Touch</a>
        </div>-->
    </section>

    <div class="about-section">
        <h1 id="about">About Us</h1>
      </div>
    <section class="container" id="container">
        <div class="image"><img src="dogs4.jpg" height="510" width="600px" style="border-radius: 20px;"></div>
        <div class="content">
            <h1>Our Puppys Online Business,</h1><b>started in the year 2022. Here we have all types of breeds. Buying a puppy is an exciting time,<br> but it’s important to be responsible in your research to make sure you purchase a healthy dog that has been raised ethically and supports good practices.<br>
            Are you ready to welcome a furry friend into your home? Look no further! ONLINE PUPPY BUYING is your one-stop destination for finding the ideal puppy companion tailored to your lifestyle and preferences.
            Benifits of buying online puppys,<ul>
      
              <li>Low price point</li>
              <li>Easier Means of Contacting the Store</li>
              <li>Gift Giving</li>
              <li>We giveVariety of Choices</li>
              <li>All breads are available</li>
            </ul></b>
        </div>
    </section>


<center>
  <section id=Info>
    <div class="header-above-buttons" >
        <h2 style="color:black;">For More Information</h2>
    </div>
    <form method="post">
        <div><input type="submit" value="Add" id="add" name="add" class="styled-button view-button"></div>
        <div><input type="submit" value="View" id="view" name="view" class="styled-button view-button"></div>
    </form>
</section>
</center>


    <main>
        <section class="contact-form">
          <h2 id="contact">Send us a message</h2>
          <form action="#" method="post">
            <div class="form-group">
              <label for="name">Your Name</label>
              <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
              <label for="email">Your Email</label>
              <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone number">Your Phone NUMBER</label>
                <input type="email" id="email" name="email" required>
              </div>
            <div class="form-group">
              <label for="message">Your Message</label>
              <textarea id="message" name="message" rows="5" required></textarea>
            </div>
            <button type="submit" class="submit-button">Send</button>
          </form>
        </section>
      </main>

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