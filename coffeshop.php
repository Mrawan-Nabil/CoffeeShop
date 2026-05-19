<?php include('server.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elkeif</title>
    <link rel="stylesheet" href="coffeshop.css">
</head>
<body>

    <header id="head">
        <nav class="navbar">
            <divc class="logo">
                <a href="coffeshop.php"><img height="100px" width="auto"  src="images/_d2922b66-030f-4c46-b69c-c9c3682448b5.png" alt="lol"></a>
            </div>
            <ul class="nav-content">
                <li ><a href="coffeshop.php">Home</a></li>
                <li ><a href="#services">Services</a></li>
                <?php if (isset($_SESSION['username'])):?>
                    <li ><a href="orders.php">Orders</a></li>
                <?php else: ?>
                    <li ><a href="log_in.php">Orders</a></li>
                <?php endif; ?>
            </ul>
            <div class="nav-content2">
                <?php if (isset($_SESSION['username'])):?>
                    <!-- <p>Welcome, <strong><?php echo $_SESSION['username']; ?></strong></p> -->
                    <p><a href="log_in.php?logout=1">Logout</a></p>
                <?php else: ?>
                    <a href="log_in.php">Join Us!</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
    <main>
        <button onclick="topFunction()" id="myBtn" title="Go to top">Top</button> 
        <script> let mybutton = document.getElementById("myBtn");
         window.onscroll = function() { 
            scrollFunction(); 
        };
          function scrollFunction() { if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) 
            { 
                mybutton.style.display = "block"; 
            } 
            else {
                 mybutton.style.display = "none";
             } 
        }
           function topFunction() { document.body.scrollTop = 0; 
           document.documentElement.scrollTop = 0; 
        } 
        </script>
        <br><br><br><br><br><br><br><br><br><br><br><br><br>
        <section id="courses" class="fade-in">
            <h1 id="services">Our Services</h1>
            <section id="products" class="fade-in"><div class="card-container">
            <div class="card">
                <img src="images/espresso.jpg" alt="product image">
                <div class="card__content">
                    <h3 class="card__title">Espresso</h3>
                    <p class="card__description">All types of coffe</p>
                    <p class="card__price"><u>Start from 7.00$</u></p>
                    <a href="orders.php"><button class="card__button">Order now</button></a>
                </div>
            </div>
            <div class="card">
                <img src="images/coffee-grains.jpg" alt="product image">
                <div class="card__content">
                    <h3 class="card__title">Roasted Ben</h3>
                    <p class="card__description">Order your own typ of ben</p>
                    <p class="card__price"><u>Sales 40%</u></p>
                    <a href="orders.php"><button class="card__button">Order now</button></a>
                </div>
            </div>
            <div class="card">
                <img src="images/pastry.jpg" alt="product image">
                <div class="card__content">
                    <h3 class="card__title">Pastry</h3>
                    <p class="card__description">Don't miss out the dessert!</p>
                    <p class="card__price"><u>Sales 30%</u></p>
                    <a href="orders.php"><button class="card__button">Order now</button></a>
                </div>
            </div>
            </div>
            </section>
        </section>
    </main>
    <footer >
        <div id="contact_us" class="fade-in">
            <h2>Contact Us</h2>
            <div class="footer-content">
                <a href="https://facebook.com" target="_blank"><img src="social icons/facebook.png" alt="Facebook"></a>
                <a href="https://twitter.com" target="_blank"><img src="social icons/twitter.png" alt="Twitter"></a>
                <a href="https://wahtsapp.com" target="_blank"><img src="social icons/whatsapp.png" alt="wahtsapp"></a>
            </div>
            <hr>
            <p style="color: aliceblue;" align="center"> &copy;2024 <b>Mrawan Nabil </b> | All rights recived </p>
        </div>
    </footer>
</body>
</html>