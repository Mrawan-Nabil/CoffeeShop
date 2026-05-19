<?php 
    include_once 'inc/config.php';
    if (session_status() === PHP_SESSION_NONE) {
    session_start();
    }
    $admin_id=1;
    $id = mt_rand(100000,999999);
    $username = $email = '';
    $usernameERR = $emailERR = $passwordERR = $confirmERR = $reformERR = $formERR = '';
    $reerrors=[];
    $logusername = $password ='';
    $logusernameERR = $logpasswordERR = $userId = '';
    $logerrors=[];
    $typeERR = $orderERR = $sizeERR = $qtyERR = $OformERR = $prefERR ='';
    $ordererrors=[];
    $type = $order = $size = $qty = $preftext = '';
    $rstatus = 'pending';
    $ostatus = 'unready';

    if(isset($_POST['register'])){
      $username = filter_input(INPUT_POST,'username',FILTER_SANITIZE_FULL_SPECIAL_CHARS);
      $email = filter_input(INPUT_POST,'email',FILTER_SANITIZE_EMAIL);
      $password1  = $_POST['password'] ?? '';
      $password2 = $_POST['password2'] ?? '';


      if(empty($_POST['username'])){
        $usernameERR = 'Name is required';
        $reerrors [] = $usernameERR ;
      }

      if(empty($_POST['email'])){
        $emailERR = 'Email is required';        
        $reerrors [] = $emailERR ;
      }elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $emailERR = 'Invalid email format';
        $reerrors []=$emailERR;
      }
  
      if(empty($password1)){
        $passwordERR = 'Password is required';
        $reerrors [] = $passwordERR ;
      }elseif(strlen($password1)<6){
        $passwordERR = 'Password must be at least 6 characters';
        $reerrors[] = $passwordERR;
      }

      if(empty($password2)){
        $confirmERR = 'Confirm Password is required';
        $reerrors[] = $confirmERR;
      }
      elseif($password1!==$password2){
        $confirmERR = 'The passwords dont match';
        $reerrors [] = $confirmERR ;
      }

      if (empty($reerrors)) {
        $hpass = password_hash($password1, PASSWORD_DEFAULT);
        $sqlcheck = $conn->prepare("select username from users where username=?");
        $sqlcheck->bind_param("s",$username);
        $sqlcheck->execute();
        $sqlcheck->store_result();
        if($sqlcheck->num_rows===0){
          $sql = $conn->prepare("INSERT INTO users (id, username, email, password) VALUES (?, ?, ?, ?)");
          $sql->bind_param("ssss", $id, $username, $email, $hpass);
          if ($sql->execute()) {
              $_SESSION['user_id']=$id;
              $_SESSION['username']=$username;
              echo "<script>
                  alert('Account created successfully! Welcome $username');
                  window.location.href = 'coffeshop.php';
                </script>"; 
              exit();
          } else {
            echo "<script>
                    alert('Error: " . $sql->error . "');
                    window.location.href = 'log_in.php';
                  </script>";
            exit();
          }
          $sql->close();
        }else {
          $reformERR = 'The Username is used';
          $reerrors [] = $reformERR ;
        } 
      }   
    }

    if(isset($_POST['login'])){
      $logusername = filter_input(INPUT_POST,'username',FILTER_SANITIZE_FULL_SPECIAL_CHARS);
      $password  = $_POST['password'] ?? '';

      if(empty($logusername)){
        $logusernameERR = 'Username is required';
        $logerrors [] = $logusernameERR ;
      }

      if(empty($password)){
        $logpasswordERR = 'Password is required';
        $logerrors [] = $logpasswordERR ;
      }

      if (empty($logerrors)) {
        //$password = password_hash($password, PASSWORD_DEFAULT);
        $sql =$conn->prepare( "select id,password from users where username=?");
        $sql->bind_param('s',$logusername);
        $sql->execute();
        $sql->store_result();

        if ($sql->num_rows===1) {
          $sql->bind_result($userId,$hashed);
          $sql->fetch();

          if(password_verify($password,$hashed)){
            $_SESSION['username']=$logusername;
            $_SESSION['user_id'] = $userId;
            header("Location: coffeshop.php");
            exit();
          } else {
            $formERR = "Incorrect username or password";
          }

        }else {
            $formERR = "Incorrect username or password";
        }

        $sql->close();

      }         
    }

    if(isset($_POST['make_order'])){
      //Orders Validatins//
      $type = trim(filter_input(INPUT_POST,'type',FILTER_SANITIZE_FULL_SPECIAL_CHARS));
      if(strlen($type)>50){$typeERR = 'Invalid input';  $ordererrors [] = $typeERR;}
      elseif(empty($type)){$typeERR = 'Type required';  $ordererrors [] = $typeERR;}

      $order = trim(filter_input(INPUT_POST,'order',FILTER_SANITIZE_FULL_SPECIAL_CHARS));
      if(strlen($order)>100){$orderERR = 'Invalid input';  $ordererrors [] = $orderERR;}
      elseif(empty($order)){$orderERR = 'Order required';  $ordererrors [] = $orderERR;}

      $size = strtolower(trim(filter_input(INPUT_POST,'size',FILTER_SANITIZE_FULL_SPECIAL_CHARS)));
      $allowed = ['small','medium','large',''];
      if (!in_array($size, $allowed, true)) $sizeERR = 'Invalid size';
      elseif(empty($size)){$sizeERR = 'Size required';  $ordererrors [] = $sizeERR;}

      $qty = filter_input(INPUT_POST, 'qty', FILTER_VALIDATE_INT);
      if ($qty === false || $qty === null) {$qtyERR = 'Quantity must be at least 1'; $ordererrors[]=$qtyERR;} 

      $preftext = filter_input(INPUT_POST,'pref',FILTER_SANITIZE_FULL_SPECIAL_CHARS);
      if(strlen($preftext)>200){$prefERR = 'Invalid input';  $ordererrors [] = $prefERR;}
      if(empty($ordererrors)){
        $sql = $conn->prepare("
        INSERT INTO orders (receipt_id,user_id,item_name,item_type,size,quantity,preferences)
        VALUES (NULL,?,?,?,?,?,?)");
        if(!$sql){
          $OformERR = 'Database prepare Error';
        }else{
          $sql ->bind_param('isssis',$_SESSION['user_id'],$order,$type,$size,$qty,$preftext);
          $ok=$sql->execute();
          $sql->close();
          if($ok){
             header('Location: '. $_SERVER['PHP_SELF'] .'?added=1');
             exit(); 
          }else{
            $OformERR = 'Database insertion Failed';
          }
        }
      }
    }

    if(isset($_POST['submit_receipt'])){
      $sql = $conn->prepare("select count(*) as cnt from orders where user_id=? and receipt_id is NULL");
      $sql->bind_param('i',$_SESSION['user_id']);
      $sql->execute();
      $res=$sql->get_result();
      $row=$res->fetch_assoc();
      $sql->close();
      $pending_count=(int)$row['cnt'];
      
      if($pending_count===0){
        $formERR = "You have no pending orders";
      }else{
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $conn->begin_transaction();

        try{
          //insertion the receipt to the receipts table
          $sql=$conn->prepare("INSERT into receipts (user_id,status)values(?,'submitted')");
          $sql->bind_param('i',$_SESSION['user_id']);
          $sql->execute();
          $receipt_id=$conn->insert_id;
          $sql->close();

          //assign the pending orders to this user receipt
          $sql=$conn->prepare("update orders set receipt_id=?,status='submitted' where user_id=? and receipt_id is NULL");
          $sql->bind_param('ii',$receipt_id,$_SESSION['user_id']);
          $sql->execute();
          $sql->close();

          $conn->commit();
          header('Location: '.$_SERVER['PHP_SELF'].'?receipt_id='.$receipt_id);
          exit();
        }catch(Exception $e){
          $conn->rollback();
          $formERR = "Failed to submit receipt: " . $e->getMessage();
        }
      }
    }

    if(isset($_POST['get_another_order'])){
      header('Location: '.$_SERVER['PHP_SELF']);
      exit();
    }

    if(isset($_POST['delete_order'])){
      $delete_id=(int)($_POST['delete_order_id'] ?? 0);
      if($delete_id>0){
        $sql=$conn->prepare("delete from orders where id=? and user_id=? and receipt_id is NULL");
        $sql->bind_param('ii',$delete_id,$_SESSION['user_id']);
        $sql->execute();
        $sql->close();
        header('Location: '.$_SERVER['PHP_SELF']);
        exit();
      }
    }

    if(isset($_GET['logout'])){
      session_destroy();
      unset($_SESSION['username']);
      header('Location: log_in.php');
    }
    
    if(isset($_SESSION['user_id'])===$admin_id){
      header('Location: admin.php');
      exit();
    }
?>
