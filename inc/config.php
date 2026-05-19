<?php 
    define('DB_HOST','localhost');
    define('DB_USER','maru');
    define('DB_PASS','mrawan2005');
    define('DB_NAME','coffeshop');
    $conn = new mysqli(DB_HOST,DB_USER,DB_PASS,DB_NAME);
    if($conn->connect_error){
        die('Connecting Faild: '.$conn->connect_error);}
?>