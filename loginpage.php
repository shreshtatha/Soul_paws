
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="loginpage.css" rel="stylesheet" type="text/css"  media="all" />
    <title>Document</title>
</head>
<body>
    <header>
        <div class="header-content">
            <a href="index.html"><img src="logo.png" title="logo"  height="10%" width="10%"/></a>
            <nav>
                <ul>
                   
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
        <!-- Button to open the modal login form -->
        <button onclick="document.getElementById('id01').style.display='block'" style="width:auto;">Login</button>

<div id="id01" class="modal">
  
  
  <form class="modal-content animate" action="project2.php" method="post">
    <div class="imgcontainer">
      <span onclick="document.getElementById('id01').style.display='none'" class="close" title="Close Modal">&times;</span>
      <img src="avtrlogin2.png" alt="Avatar" class="avatar" height="100px" width="20px">
    </div>

    <div class="container">
      <label for="uname"><b>Username</b></label>
      <input type="text" placeholder="Enter Username" name="uname" required>

      <label for="password"><b>Password</b></label>
      <input type="password" placeholder="Enter Password" name="password" required>
      
      <button  type="submit">Login</button>
      <label>
        <input type="checkbox" checked="checked" name="remember"> Remember me
      </label>
    </div>

    <div class="container" style="background-color: #d4d693">
      <button type="button" onclick="document.getElementById('id01').style.display='none'" class="cancelbtn">Cancel</button>
      <span class="password">Forgot <a href="#">password?</a></span>
    </div>
  </form>
</div>

<script>
// Get the modal
var modal = document.getElementById('id01');

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>
    </section>
    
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