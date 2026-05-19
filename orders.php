<?php
    include_once 'server.php';
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) { header('Location: log_in.php'); exit(); }
?>
<?php include('inc/header.php');?>
<!-- Order Card -->
<div class="flip-card" style="margin-top: -50px;">
  <div class="flip-card__inner flipped">
    <!-- Order Form Face -->
    <div class="flip-card__back">
        <div class="title">Make Order</div>
      <form class="flip-card__form" method="post" action="">
        
        <!-- Error Message -->
        <div class="<?php echo $OformERR ? 'invalid-feedback is-invalid' : '' ;?>">
          <?php echo $OformERR; ?>
        </div>

        <div class="form-row">
            <!-- Order type -->
            <input 
              class="flip-card__input <?php echo $typeERR ? 'is-invalid' : '' ;?>" 
              name="type" 
              placeholder="Coffee | Pastry | Beans" 
              type="text" 
              value="<?php echo empty($OformERR)?htmlspecialchars($type):''; ?>">

            <!-- Order item -->
            <input 
              class="flip-card__input <?php echo $orderERR ? 'is-invalid' : '' ;?>" 
              name="order" 
              placeholder="<?php echo $orderERR ? $orderERR : 'Order Item'; ?>" 
              type="text" 
              value="<?php echo empty($OformERR)?htmlspecialchars($order):''; ?>">
        </div>

        <div class="form-row">
            <!-- Size -->
            <input 
                class="flip-card__input <?php echo $sizeERR ? 'is-invalid' : '' ;?>" 
                name="size" 
                placeholder="Large | Medium | Small" 
                type="text" 
                value="<?php echo empty($OformERR)?htmlspecialchars($size):''; ?>">
                <!-- Quantity -->
            <input 
                class="flip-card__input <?php echo $qtyERR ? 'is-invalid' : '' ;?>" 
                name="qty" 
                placeholder="<?php echo $qtyERR ? $qtyERR : 'Quantity'; ?>" 
                type="number" min="1">
        </div>
          
        <!-- Preferences -->
        <input 
          class="flip-card__input <?php echo $prefERR ? 'is-invalid' : '' ;?>" 
          name="pref"
          style="width : 77%;" 
          placeholder="<?php echo $prefERR ? $prefERR : 'Special Preferences?'; ?>" 
          type="textarea" 
          value="<?php echo empty($OformERR)?htmlspecialchars($preftext):''; ?>">          
  

        <!-- Submit -->
        <button type="submit" name="make_order" class="flip-card__btn">Place Order</button>
      </form>
    </div>
    
  </div>
</div>

<!-- Order Table Card -->   
    <div class="flip-card-order" >
      <div class="flip-card__inner flipped">
        <div class="flip-card__order">
            <form class="flip-card__form" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
              <div class="<?php echo $formERR ? 'invalid-feedback'.' '.'is-invalid' : '' ;?>"><?php echo $formERR; ?></div>
                <!-- Title -->

                <!-- Table -->
                <?php if(!empty($_GET['receipt_id'])):?>
                  <div class="title">Your Receipt</div>
                  <?php
                          
                            $rid = (int)$_GET['receipt_id'];

                            $sql=$conn->prepare("select id,user_id,date,status from receipts where id=? and user_id=?");
                            $sql->bind_param('ii',$rid,$user_id);
                            $sql->execute();
                            $res=$sql->get_result();
                            if($res->num_rows===0){
                              echo 'Receipt not found';
                            }else{
                              $receipt = $res->fetch_assoc();
                              echo "<h2 style='background-color:green;padding:7px;'>Receipt #" . (int)$receipt['id'] . " — " . htmlspecialchars($receipt['status']) . "</h2>";
                              echo "<p>Date: " . htmlspecialchars($receipt['date']) . "</p>";

                              // fetch orders for this receipt
                              $stmt = $conn->prepare("SELECT item_name, item_type, size, quantity, preferences, status FROM orders WHERE receipt_id = ?");
                              $stmt->bind_param('i', $rid);
                              $stmt->execute();
                              $orders = $stmt->get_result();

                              echo "<table class='order-table'><thead><tr><th>Item</th><th>Type</th><th>Size</th><th>Qty</th><th>Pref</th></tr></thead><tbody>";
                              while ($o = $orders->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($o['item_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($o['item_type']) . "</td>";
                                echo "<td>" . htmlspecialchars($o['size']) . "</td>";
                                echo "<td>" . (int)$o['quantity'] . "</td>";
                                echo "<td>" . htmlspecialchars($o['preferences']) . "</td>";
                                echo "</tr>";
                              }
                              echo "</tbody></table>";
                              $stmt->close();
                            }
                          
                  ?>
                  <button type="submit" name="get_another_order" style="width: 200px;" class="flip-card__sbtn">Make Another Order</button>
                <?php else:?>
                  <div class="title">Your Order</div>
                  <table class="order-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Order</th>
                            <th>Size</th>
                            <th>Quantity</th>
                            <th>Actions</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = $conn->prepare("select id,item_name,item_type,size,quantity,preferences,status
                            from orders where user_id=? and receipt_id is NULL
                            order by id");
                            $sql->bind_param('i',$user_id);
                            $sql->execute();
                            $res=$sql->get_result();
                            while($r = $res->fetch_assoc()){
                                // echo rows, escape output
                                echo '<tr>';
                                    echo '<td>#' . (int)$r['id'] . '</td>';
                                    echo '<td>' . htmlspecialchars($r['item_name']) . '</td>';
                                    echo '<td>' . htmlspecialchars($r['size']) . '</td>';
                                    echo '<td>' . (int)$r['quantity'] . '</td>';
                                    // echo '<td>' . htmlspecialchars($r['preferences']) . '</td>';
                                    // include delete button/form for that order id:
                                    echo '<td>
                                        <form method="post"  style="display:inline">
                                        <input type="hidden" name="edit_order_id" value="'.(int)$r['id'].'">
                                        <button class="flip-card__btn" name="edit_order">Edit</button>
                                        <input type="hidden" name="delete_order_id" value="'.(int)$r['id'].'">
                                        <button class="flip-card__btn" style="background:#e74c3c; color:#fff;" name="delete_order">Delete</button>
                                        </form>
                                    </td>';
                                    if($r['status']==='ready'):echo '<td style="background-color: #30da3bff; color:white;">Ready</td>';
                                    else:echo '<td style="background-color: #e74c3c; color:white;">Unready</td>';
                                    endif;
                                echo '</tr>';
                            }
                            $sql->close();
                        ?>
                            <!-- <tr>
                            <td>#1</td>
                            <td>Espresso</td>
                            <td>Double</td>
                            <td>2</td>
                            <td>
                            <button class="flip-card__btn">Edit</button>
                            <button class="flip-card__btn" style="background:#e74c3c; color:#fff;">Delete</button>
                            </td>
                            <td style="background-color: #30da3bff; color:white;">Ready</td>
                            </tr> -->
                    </tbody>
                  </table>
                  <button type="submit" name="submit_receipt" class="flip-card__sbtn">Get Receipt</button>
                <?php endif;?>
                
            </form>
        </div>
      </div>
    </div>


<?php include('inc/footer.php');?>