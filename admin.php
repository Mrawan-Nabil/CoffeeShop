<?php
    include_once 'server.php';
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) { header('Location: log_in.php'); exit(); }
?>
<?php include('inc/header.php');?>


<?php include('inc/footer.php');?>