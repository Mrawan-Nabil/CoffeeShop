<?php include('server.php'); ?>
<!-- <?php if (isset($_SESSION['success'])): ?>
  <div class="success_create">
    <?= $_SESSION['success']; ?>
  </div>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
  <div class="error_create">
    <?= $_SESSION['error']; ?>
  </div>
  <?php unset($_SESSION['error']); ?>
<?php endif; ?> -->

<?php 
$currentPage = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Us - Elkaif</title>
    <?php if($currentPage === "orders.php"): ?>
        <link rel="stylesheet" href="order.css">
    <?php else: ?>
        <link rel="stylesheet" href="log_in.css">
    <?php endif; ?>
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
                <?php if (isset($_SESSION['user_id'])):?>
                    <li ><a href="orders.php">Orders</a></li>
                <?php elseif(isset($_SESSION['user_id'])===$admin_id): ?>
                    <li ><a href="admin.php">Dashboard</a></li>
                <?php else: ?>
                    <li ><a href="log_in.php">Orders</a></li>
                <?php endif; ?>
            </ul>
            <div class="nav-content2">
                <?php if (isset($_SESSION['user_id'])):?>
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
        <!-- /* inherit From Uiverse.io by andrew-demchenk0 -->
        <div class="wrapper">