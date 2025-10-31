<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Barcode Scanner | Grocery Store Allocation</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* 🌌 Page Background */
body {
  font-family: "Poppins", sans-serif;
  margin: 0;
  padding: 0;
  overflow-x: hidden;
  height: 100vh;
  background: linear-gradient(135deg, #0d1b2a, #1b263b, #415a77, #778da9, #a9d6e5);
  background-size: 400% 400%;
  animation: gradientFlow 18s ease infinite;
  color: #edf2f4;
  display: flex;
  flex-direction: column;
  align-items: center;
}

/* 🌈 Animated Gradient */
@keyframes gradientFlow {
  0% {background-position: 0% 50%;}
  50% {background-position: 100% 50%;}
  100% {background-position: 0% 50%;}
}

/* 🧊 Glass Navbar */
.navbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  background: rgba(13, 27, 42, 0.6);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid rgba(255,255,255,0.1);
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 50px;
  padding: 18px 0;
  box-shadow: 0 2px 10px rgba(0,0,0,0.4);
  z-index: 1000;
}

.navbar a {
  color: #edf6f9;
  text-decoration: none;
  font-weight: 600;
  font-size: 17px;
  letter-spacing: 0.5px;
  position: relative;
  transition: all 0.3s ease;
  padding: 8px 12px;
}

.navbar a::after {
  content: "";
  position: absolute;
  bottom: -4px;
  left: 0;
  width: 0%;
  height: 3px;
  background: linear-gradient(90deg, #00b4d8, #48cae4, #90e0ef);
  border-radius: 2px;
  transition: width 0.3s ease;
}

.navbar a:hover::after {
  width: 100%;
}

.navbar a:hover {
  color: #caf0f8;
  text-shadow: 0 0 8px rgba(144, 224, 239, 0.8);
  transform: translateY(-2px);
}

/* 💫 Scanner Section */
.container {
  text-align: center;
  margin-top: 160px;
  background: rgba(255, 255, 255, 0.07);
  backdrop-filter: blur(10px);
  padding: 40px 60px;
  border-radius: 20px;
  box-shadow: 0 0 30px rgba(0, 180, 216, 0.2);
  animation: fadeIn 2s ease-in-out;
}

h2 {
  font-size: 36px;
  background: linear-gradient(90deg, #00b4d8, #48cae4, #90e0ef);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  margin-bottom: 15px;
}

p {
  font-size: 18px;
  color: #e0fbfc;
  margin-bottom: 20px;
}

form {
  margin-top: 20px;
}

input {
  padding: 12px;
  border: none;
  border-radius: 10px;
  font-size: 16px;
  width: 280px;
  outline: none;
  text-align: center;
  background: rgba(255,255,255,0.2);
  color: #fff;
  transition: all 0.3s ease;
}

input::placeholder {
  color: #dbe9f4;
}

input:focus {
  background: rgba(255,255,255,0.3);
  box-shadow: 0 0 10px rgba(0,180,216,0.7);
}

button {
  padding: 12px 22px;
  background: linear-gradient(90deg, #00b4d8, #48cae4);
  color: #fff;
  border: none;
  border-radius: 10px;
  margin-left: 10px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s ease;
}

button:hover {
  background: #90e0ef;
  color: #023047;
  box-shadow: 0 0 20px rgba(144,224,239,0.6);
  transform: scale(1.05);
}

/* 🚪 Logout Button */
.logout-btn {
  position: fixed;
  bottom: 30px;
  left: 30px;
  background: linear-gradient(90deg, #1b263b, #415a77);
  color: #edf6f9;
  padding: 12px 26px;
  border: none;
  border-radius: 30px;
  font-size: 16px;
  cursor: pointer;
  font-weight: 600;
  box-shadow: 0 0 10px rgba(0, 180, 216, 0.4);
  transition: all 0.3s ease;
}

.logout-btn:hover {
  background: #00b4d8;
  color: #fff;
  box-shadow: 0 0 25px rgba(0, 180, 216, 0.9);
  transform: scale(1.08);
}

/* 🌠 Animations */
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(40px);}
  to {opacity: 1; transform: translateY(0);}
}
</style>
</head>
<body>

<!-- 🧊 Navbar -->
<div class="navbar">
  <a href="welcome.php">🏠 Home</a>
  <a href="map_inventory.php">🗺️ Map & Inventory</a>
  <a href="scanner.php">📷 Barcode Scanner</a>
</div>

<!-- 💫 Scanner Form -->
<div class="container">
  <h2>Barcode Scanner</h2>
  <p>Scan or enter a product barcode below:</p>

  <form method="post">
    <input type="text" name="barcode" placeholder="Enter barcode" required>
    <button type="submit">Add to Cart</button>
  </form>

  <?php
  $pdo = new PDO("mysql:host=localhost;dbname=grocerydb","root","");
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $barcode = trim($_POST['barcode']);
      $stmt = $pdo->prepare("SELECT * FROM products WHERE barcode=?");
      $stmt->execute([$barcode]);
      $product = $stmt->fetch(PDO::FETCH_ASSOC);

      if ($product) {
          $_SESSION['cart_count'] = ($_SESSION['cart_count'] ?? 0) + 1;
          $_SESSION['cart_total'] = ($_SESSION['cart_total'] ?? 0) + ($product['price'] ?? 0);

          echo "<p style='color:#90ee90; font-weight:600; margin-top:15px;'>✅ Added: <strong>".htmlspecialchars($product['name'])."</strong> (RM ".number_format($product['price'] ?? 0, 2).")</p>";
      } else {
          echo "<p style='color:#ff6b6b; font-weight:600; margin-top:15px;'>❌ Barcode not found.</p>";
      }
  }
  ?>
</div>

<!-- 🚪 Logout Button -->
<form action="logout.php" method="post">
  <button type="submit" class="logout-btn">🔒 Logout</button>
</form>

</body>
</html>
