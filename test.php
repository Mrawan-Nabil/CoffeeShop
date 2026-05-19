<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Us - Elkaif</title>
    
    <link rel="stylesheet" href="coffeshop.css">
    <link rel="stylesheet" href="log_in.css">
</head>
<body>
    <header id="head">
        <nav class="navbar">
            <div class="logo">
                <img height="100px" width="auto"  src="images/_d2922b66-030f-4c46-b69c-c9c3682448b5.png" alt="lol">
            </div>
            <ul class="nav-content">
                <li ><a href="coffeshop.html">Home</a></li>
                <li ><a href="coffeshop.html">Services</a></li>
                <li ><a href="#contact_us">Contact</a></li>
            </ul>
            <div class="nav-content2">
                <a href="log_in.php">Join Us!</a>
                <!-- <a href="">Sign up</a> -->
            </div>
        </nav>
    </header>
    <main>
        <br><br><br><br><br><br><br><br><br><br><br>
<div class="invalid-feedback">This is a test error</div>


        <div class="form-row">
            <!-- Order type -->
            <input 
              class="flip-card__input <?php echo $typeERR ? 'is-invalid' : '' ;?>" 
              name="type" 
              placeholder="<?php echo $typeERR ? $typeERR : 'Coffee | Pastry | Beans'; ?>" 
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
                placeholder="<?php echo $sizeERR ? $sizeERR : 'Large | Medium | Small'; ?>" 
                type="text" 
                value="<?php echo empty($OformERR)?htmlspecialchars($size):''; ?>">
                <!-- Quantity -->
            <input 
                class="flip-card__input <?php echo $qtyERR ? 'is-invalid' : '' ;?>" 
                name="qty" 
                placeholder="<?php echo $qtyERR ? $qtyERR : 'Quantity'; ?>" 
                type="number" min="1">
        </div>

        <script>
  const typeSelect = document.getElementById('type');
  const itemList   = document.getElementById('items');

  const options = {
    coffee: ["Espresso", "Latte", "Cappuccino", "Spanish Latte"],
    pastry: ["Croissant", "Donut", "Muffin"],
    beans:  ["Arabica", "Robusta", "Liberica"]
  };

  typeSelect.addEventListener('change', function() {
    const selectedType = this.value;
    itemList.innerHTML = ""; // clear old options

    if (options[selectedType]) {
      options[selectedType].forEach(item => {
        const option = document.createElement('option');
        option.value = item;
        itemList.appendChild(option);
      });
    }
  });
</script>

<?php include('inc/footer.php');?>
