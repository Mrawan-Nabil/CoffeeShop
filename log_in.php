
<?php include('inc/header.php'); ?>
   <?php if (!empty($successMessage)): ?>
      <div class="success_create"><?= $successMessage; ?></div>
   <?php endif; ?>
   <div class="card-switch"> 
     <label class="switch">
       <input type="checkbox" class="toggle" <?php echo !empty($reerrors) ? 'checked' : ''; ?>>
       <span class="slider"></span>
       <span class="card-side"></span>
       <div class="flip-card__inner">
         <!-- Login Face -->
         <div class="flip-card__front">
           <div class="title">Log in</div>
           <form class="flip-card__form " name="login" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
               <div class="<?php echo $formERR ? 'invalid-feedback'.' '.'is-invalid' : '' ;?>"><?php echo $formERR; ?></div>
               <input class="flip-card__input <?php echo $logusernameERR ? 'is-invalid' : '' ;?>" 
                    name="username" placeholder="<?php echo $logusernameERR ? $logusernameERR : 'Username'; ?>" type="text" value="<?php echo empty($formERR)?htmlspecialchars($logusername):''; ?>">
               <input class="flip-card__input <?php echo $logpasswordERR ? 'is-invalid' : '' ;?>" name="password" placeholder="<?php echo $logpasswordERR ? $logpasswordERR : 'Password'; ?>" type="password">
               <button type="submit" name="login" class="flip-card__btn">Let`s go!</button>
           </form>
         </div>
         <!-- Signup Face -->
         <div class="flip-card__back <?php echo !empty($logerrors) ? 'flipped' : ''; ?>">
           <div class="title">Sign up</div>
            <form class="flip-card__form" name="register" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" novalidate>
                  <div class="<?php echo $reformERR ? 'invalid-feedback'.' '.'is-invalid' : '' ;?>"><?php echo $reformERR; ?></div>
             <input class="flip-card__input <?php echo $usernameERR ? 'is-invalid' : '' ;?>" 
                    name="username" placeholder="<?php echo $usernameERR ? $usernameERR : 'Username'; ?>" type="text" value="<?php echo htmlspecialchars($username); ?>">

             <input class="flip-card__input <?php echo $emailERR ? 'is-invalid' : '' ;?>" 
                    name="email" placeholder="<?php echo $emailERR ? $emailERR : 'Email'; ?>" type="email" value="<?php echo $emailERR?'':htmlspecialchars($email); ?>">

             <input class="flip-card__input <?php echo $passwordERR ? 'is-invalid' : '' ;?>" 
                    name="password" placeholder="<?php echo $passwordERR ? $passwordERR : 'Password'; ?>" type="password">

             <input class="flip-card__input <?php echo $confirmERR ? 'is-invalid' : '' ;?>" 
                    name="password2" placeholder="<?php echo $confirmERR ? $confirmERR : 'Confirm Password'; ?>" type="password">

             <button type="submit" name="register" class="flip-card__btn">Join!</button>
           </form>
         </div>

       </div>
     </label>
      </div>  
</div>
<?php include('inc/footer.php');?>
