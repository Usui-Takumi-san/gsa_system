<!-- navbar.php -->
<style>
.navbar {
  width: 100%;
  background-color: #2e7d32;
  overflow: hidden;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 12px 0;
}

.navbar a {
  color: white;
  text-decoration: none;
  padding: 14px 20px;
  font-size: 16px;
  transition: background 0.3s;
}

.navbar a:hover {
  background-color: #1b5e20;
}

.navbar .active {
  background-color: #a6f77b;
  color: #2e7d32;
  font-weight: bold;
}

.cart-summary {
  position: absolute;
  right: 20px;
  color: white;
  font-weight: bold;
  background: #1b5e20;
  padding: 6px 10px;
  border-radius: 8px;
  font-size: 14px;
}
</style>

<div class="navbar">
  <a href="welcome.php" class="<?php if(basename($_SERVER['PHP_SELF'])=='welcome.php') echo 'active'; ?>">🏠 Welcome</a>
  <a href="map_inventory.php" class="<?php if(basename($_SERVER['PHP_SELF'])=='map_inventory.php') echo 'active'; ?>">🗺️ Map & Inventory</a>
  <a href="scanner.php" class="<?php if(basename($_SERVER['PHP_SELF'])=='scanner.php') echo 'active'; ?>">📷 Barcode Scanner</a>
  <div class="cart-summary">
    🛒 Items: <?php echo isset($_SESSION['cart_count']) ? $_SESSION['cart_count'] : 0; ?> |
    RM <?php echo isset($_SESSION['cart_total']) ? number_format($_SESSION['cart_total'],2) : '0.00'; ?>
  </div>
</div>
