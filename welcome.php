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
<title>Welcome | Grocery Store Allocation</title>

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
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  background: linear-gradient(135deg, #0d1b2a, #1b263b, #415a77, #778da9, #a9d6e5);
  background-size: 400% 400%;
  animation: gradientFlow 18s ease infinite;
  color: #edf2f4;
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

/* 💫 Welcome Section */
.welcome-container {
  text-align: center;
  animation: fadeIn 2s ease-in-out;
  margin-top: 100px;
}

h1 {
  font-size: 56px;
  font-weight: 700;
  text-transform: uppercase;
  background: linear-gradient(90deg, #00b4d8, #48cae4, #ade8f4, #caf0f8);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-size: 300%;
  animation: shimmerText 8s linear infinite;
  letter-spacing: 3px;
  margin-bottom: 20px;
}

p {
  font-size: 20px;
  color: #e0fbfc;
  max-width: 700px;
  margin: 0 auto;
  line-height: 1.7;
  animation: slideUp 2s ease-out;
  opacity: 0.9;
}

/* ✨ Floating Icons */
.icons {
  margin-top: 50px;
  display: flex;
  justify-content: center;
  gap: 70px;
  animation: fadeIn 2s 1.5s ease-in-out both;
}

.icon {
  font-size: 55px;
  color: #48cae4;
  transition: transform 0.4s, color 0.4s;
  cursor: pointer;
}

.icon:hover {
  transform: scale(1.25) rotate(4deg);
  color: #90e0ef;
  text-shadow: 0 0 12px rgba(144, 224, 239, 0.8);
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

@keyframes slideUp {
  from {opacity: 0; transform: translateY(60px);}
  to {opacity: 1; transform: translateY(0);}
}

@keyframes shimmerText {
  0% {background-position: 0%;}
  100% {background-position: 200%;}
}
</style>
</head>
<body>

<!-- 🧊 Beautiful Navbar -->
<div class="navbar">
  <a href="welcome.php">🏠 Home</a>
  <a href="map_inventory.php">🗺️ Map & Inventory</a>
  <a href="scanner.php">📷 Barcode Scanner</a>
</div>

<!-- 🌌 Centered Welcome Section -->
<div class="welcome-container">
  <h1>Welcome to Grocery Store Allocation</h1>
  <p>Experience a beautifully modern platform to manage your store —  
  blending efficiency, style, and smart technology into one seamless experience.</p>

  <div class="icons">
    <div class="icon">🗺️</div>
    <div class="icon">📦</div>
    <div class="icon">📷</div>
    <div class="icon">🛒</div>
  </div>
</div>

<!-- 🚪 Logout Button -->
<form action="logout.php" method="post">
  <button type="submit" class="logout-btn">🔒 Logout</button>
</form>

</body>
</html>
